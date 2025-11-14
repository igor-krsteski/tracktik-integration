<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Services\TrackTikService;
use App\DTO\EmployeeDTO;
use App\Exceptions\TrackTikException;

class TrackTikServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Use dummy config for tests
        config()->set('tracktik', [
            'oauth2' => [
                'client_id'     => 'test_client',
                'client_secret' => 'test_secret',
                'token_url'     => 'https://tracktik.test/oauth/token',
                'scope'         => 'default',
            ],
            'api' => [
                'base_url' => 'https://tracktik.test/api',
            ],
            'token_cache_seconds' => 3000,
        ]);

        // Prevent cache between tests
        Cache::flush();
    }

    public function it_sends_employee_successfully()
    {
        $dto = new EmployeeDTO(
            'E001', 'John', 'Doe', 'john@example.com', '555-9999', '123 Main St', '2024-10-10', 'Guard', 'A1', 'provider1'
        );

        Http::fake([
            'https://tracktik.test/oauth/token' => Http::response(['access_token' => 'abc123', 'expires_in' => 3600], 200),
            'https://tracktik.test/api/employees' => Http::response(['id' => 'uuid'], 200),
        ]);

        $service = new TrackTikService();
        $response = $service->sendEmployee($dto, 'provider1');

        $this->assertEquals('uuid', $response['id']);
    }

    public function it_retries_with_put_on_conflict()
    {
        $dto = new EmployeeDTO(
            'E002', 'Jane', 'Smith', 'jane@example.com', '555-8888', '456 Main St', '2024-11-11', 'Supervisor', 'B2', 'provider1'
        );

        Http::fake([
            'https://tracktik.test/oauth/token' => Http::response(['access_token' => 'abc123', 'expires_in' => 3600], 200),
            'https://tracktik.test/api/employees' => Http::response([], 409), // Conflict
            'https://tracktik.test/api/employees/E002' => Http::response(['id' => 'E002'], 200),
        ]);

        $service = new TrackTikService();
        $response = $service->sendEmployee($dto, 'provider1');

        $this->assertEquals('E002', $response['id']);
    }

    public function it_handles_error_response()
    {
        $this->expectException(\Exception::class);

        $dto = new EmployeeDTO(
            'E003', 'Fail', 'Case', 'fail@example.com', '000-0000', '789 Main St', '2024-12-12', 'Guard', 'C3', 'provider1'
        );

        Http::fake([
            'https://tracktik.test/oauth/token' => Http::response(['access_token' => 'abc123'], 200),
            'https://tracktik.test/api/employees' => Http::response(['error' => 'Internal'], 500),
        ]);

        $service = new TrackTikService();
        $service->sendEmployee($dto, 'provider1'); 
    }

    public function it_throws_when_config_is_missing()
    {
        config()->set('tracktik', []); // remove required config

        $this->expectException(TrackTikException::class);
        $this->expectExceptionMessage('Missing TrackTik configuration');

        new TrackTikService();
    }
}
