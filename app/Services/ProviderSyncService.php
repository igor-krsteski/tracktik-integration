<?php

namespace App\Services;

use App\Interfaces\EmployeeMapperInterface;

class ProviderSyncService
{
    public function __construct(
        private TrackTikService $trackTik
    ) {}

    public function syncEmployee(array $employee, EmployeeMapperInterface $mapper, string $provider): array
    {
        $dto = $mapper->map($employee);
        return $this->trackTik->sendEmployee($dto, $provider);
    }
}
