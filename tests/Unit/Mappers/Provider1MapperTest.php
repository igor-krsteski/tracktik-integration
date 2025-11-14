<?php

namespace Tests\Unit\Mappers;

use Tests\TestCase;
use App\Services\Mapping\Provider1Mapper;
use App\DTO\EmployeeDTO;

class Provider1MapperTest extends TestCase
{
    public function test_it_maps_provider1_payload_to_employee_dto()
    {
        $payload = [
            'emp_id' => 'P1_001',
            'first_name' => 'Alice',
            'last_name' => 'Smith',
            'email_address' => 'alice.smith@provider1.com',
            'phone' => '+1-555-0101',
            'job_title' => 'Security Officer',
            'dept' => 'Building A',
            'hire_date' => '2024-01-15',
            'employment_status' => 'active',
        ];

        $mapper = new Provider1Mapper();
        $dto = $mapper->map($payload);

        // Assertions for all mapped fields
        $this->assertInstanceOf(EmployeeDTO::class, $dto);
        $this->assertEquals('P1_001', $dto->employeeId);
        $this->assertEquals('Alice', $dto->firstName);
        $this->assertEquals('Smith', $dto->lastName);
        $this->assertEquals('alice.smith@provider1.com', $dto->email);
        $this->assertEquals('+1-555-0101', $dto->phoneNumber);
        $this->assertEquals('Security Officer', $dto->position);
        $this->assertEquals('Building A', $dto->department);
        $this->assertEquals('2024-01-15', $dto->startDate);
        $this->assertEquals('active', $dto->status);
    }
}
