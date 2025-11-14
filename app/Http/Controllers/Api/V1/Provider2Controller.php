<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Services\Mapping\Provider2Mapper;
use App\Services\ProviderSyncService;
use App\Validators\Provider2EmployeeValidator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class Provider2Controller extends Controller
{
    public function __construct(
        private ProviderSyncService $syncService,
        private Provider2Mapper $mapper,
        private Provider2EmployeeValidator $validator
    ) {}

    public function store(Request $request): JsonResponse
    {
        $payload = $request->json()->all();

        try {
            $employees = is_array($payload) && array_is_list($payload)
                ? $payload
                : [$payload];

            // Delegate validation to reusable class
            $this->validator->validate($employees);

            $results = [];
            foreach ($employees as $employee) {
                $results[] = $this->syncService->syncEmployee($employee, $this->mapper, 'provider2');
            }

            return response()->json(['success' => true, 'results' => $results], 200);
        } catch (ValidationException $ve) {
            return response()->json(['success' => false, 'errors' => $ve->errors()], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
