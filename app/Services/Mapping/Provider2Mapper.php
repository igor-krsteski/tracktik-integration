<?php

namespace App\Services\Mapping;

use App\DTO\EmployeeDTO;
use App\Interfaces\EmployeeMapperInterface;

class Provider2Mapper implements EmployeeMapperInterface
{
    public function map(array $data): EmployeeDTO
    {
        return new EmployeeDTO(
            employeeId: $data['employee_number'],
            firstName: $data['personal_info']['given_name'],
            lastName: $data['personal_info']['family_name'],
            email: $data['personal_info']['email'],
            phoneNumber: $data['personal_info']['mobile'] ?? null,
            position: $data['work_info']['role'] ?? null,
            department: $data['work_info']['division'] ?? null,
            startDate: $data['work_info']['start_date'] ?? null,
            status: $this->mapStatus($data['work_info']['current_status'] ?? 'inactive')
        );
    }

    private function mapStatus(string $status): string
    {
        return match ($status) {
            'employed' => 'active',
            'terminated' => 'terminated',
            'on_leave' => 'inactive',
            default => 'inactive',
        };
    }
}
