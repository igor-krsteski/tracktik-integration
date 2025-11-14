<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\DTO\EmployeeDTO;
use App\Exceptions\TrackTikException;

class TrackTikService
{
    private string $clientId;
    private string $clientSecret;
    private string $tokenUrl;
    private string $apiBase;
    private string $scope;
    private int $tokenTtl;

    public function __construct()
    {
        $cfg = config('tracktik');

        if (! $cfg || empty($cfg['oauth2']['client_id'])) {
            throw new TrackTikException('Missing TrackTik configuration. Please check config/tracktik.php.');
        }

        $this->clientId     = $cfg['oauth2']['client_id'];
        $this->clientSecret = $cfg['oauth2']['client_secret'];
        $this->tokenUrl     = $cfg['oauth2']['token_url'];
        $this->scope        = $cfg['oauth2']['scope'];
        $this->apiBase      = rtrim($cfg['api']['base_url'], '/');
        $this->tokenTtl     = (int) ($cfg['token_cache_seconds'] ?? 3000);
    }

    /**
     * Retrieve and cache an OAuth2 access token.
     */
    private function getAccessToken(): string
    {
        $cacheKey = 'tracktik:access_token';

        if ($token = Cache::get($cacheKey)) {
            return $token;
        }

        $response = Http::asForm()->post($this->tokenUrl, [
            'grant_type'    => 'client_credentials',
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'scope'         => $this->scope,
        ]);

        if (! $response->successful()) {
            throw new TrackTikException(
                'Failed to obtain access token: ' . $response->body()
            );
        }

        $data   = $response->json();
        $token  = $data['access_token'] ?? null;
        $expiry = $data['expires_in'] ?? $this->tokenTtl;

        if (! $token) {
            throw new TrackTikException('Invalid OAuth2 response from TrackTik.');
        }

        Cache::put($cacheKey, $token, now()->addSeconds((int) $expiry - 30));

        return $token;
    }

    /**
     * Creates or updates an employee in TrackTik.
     */
    public function sendEmployee(EmployeeDTO $employee, string $provider = null): array
    {
        try {
            $token = $this->getAccessToken();
            $payload = $employee->toArray();

            $response = Http::retry(3, 200,  throw: false)
                ->withToken($token)
                ->post("{$this->apiBase}/employees", $payload);

            // Attempt to create the employee in TrackTik.
            // If the employee already exists, TrackTik may respond with 409 Conflict.
            // In that case, retry with PUT (update).
            // Note: If TrackTik does not return 409 on duplicates, we might later check
            // existence via the "GET /employees/{id}" endpoint or maintain local tracking.
            if ($response->status() === 409) {
                $response = Http::retry(3, 200,  throw: false)
                    ->withToken($token)
                    ->put("{$this->apiBase}/employees/{$employee->employeeId}", $payload);
            }

            if (! $response->successful()) {
                throw new \Exception("TrackTik API error ({$response->status()}): " . $response->body());
            }

            return $response->json();
        } catch (\Throwable $e) {
            // Log error to database with context
            \App\Models\ApiLog::create([
                'provider' => $provider,
                'employee_id' => $employee->employeeId,
                'level' => 'error',
                'message' => $e->getMessage(),
                'context' => [
                    'trace' => $e->getTraceAsString(),
                    'payload' => $employee->toArray(),
                ],
            ]);

            throw $e; // re-throw
        }
    }
}
