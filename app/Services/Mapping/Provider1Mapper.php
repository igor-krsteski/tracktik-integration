<?php

namespace App\Services\Mapping;

use App\DTO\EmployeeDTO;
use App\Interfaces\EmployeeMapperInterface;

class Provider1Mapper implements EmployeeMapperInterface
{
    public function map(array $data): EmployeeDTO
    {
        return new EmployeeDTO(
            employeeId: $data['emp_id'],
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            email: $data['email_address'],
            phoneNumber: $data['phone'] ?? null,
            position: $data['job_title'] ?? null,
            department: $data['dept'] ?? null,
            startDate: $data['hire_date'] ?? null,
            status: $this->mapStatus($data['employment_status'] ?? 'inactive')
        );
    }

    private function mapStatus(string $status): string
    {
        return match ($status) {
            'active' => 'active',
            'inactive' => 'inactive',
            'terminated' => 'terminated',
            default => 'inactive',
        };
    }
}
