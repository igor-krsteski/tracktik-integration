<?php

namespace App\DTO;

class EmployeeDTO
{
    public function __construct(
        public string $employeeId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public ?string $phoneNumber = null,
        public ?string $position = null,
        public ?string $department = null,
        public ?string $startDate = null,
        public string $status = 'active',
    ) {}

    public function toArray(): array
    {
        return [
            'employeeId'  => $this->employeeId,
            'firstName'   => $this->firstName,
            'lastName'    => $this->lastName,
            'email'       => $this->email,
            'phoneNumber' => $this->phoneNumber,
            'position'    => $this->position,
            'department'  => $this->department,
            'startDate'   => $this->startDate,
            'status'      => $this->status,
        ];
    }
}
