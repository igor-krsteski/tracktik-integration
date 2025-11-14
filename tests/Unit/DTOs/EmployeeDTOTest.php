<?php

namespace Tests\Unit\DTOs;

use Tests\TestCase;
use App\DTO\EmployeeDTO;

class EmployeeDTOTest extends TestCase
{
    public function test_it_creates_employee_dto_and_converts_to_array()
    {
        $dto = new EmployeeDTO(
            'E123',            // employeeId
            'John',            // firstName
            'Doe',             // lastName
            'john@example.com',// email
            '+1-555-0100',     // phoneNumber
            'Security Guard',  // position
            'Night Shift',     // department
            '2024-01-01',      // startDate
            'active'           // status
        );

        // Assert each property
        $this->assertEquals('E123', $dto->employeeId);
        $this->assertEquals('John', $dto->firstName);
        $this->assertEquals('Doe', $dto->lastName);
        $this->assertEquals('john@example.com', $dto->email);
        $this->assertEquals('+1-555-0100', $dto->phoneNumber);
        $this->assertEquals('Security Guard', $dto->position);
        $this->assertEquals('Night Shift', $dto->department);
        $this->assertEquals('2024-01-01', $dto->startDate);
        $this->assertEquals('active', $dto->status);

        // Convert to array
        $array = $dto->toArray();

        // Assert array keys and values
        $this->assertIsArray($array);
        $this->assertEquals('E123', $array['employeeId']);
        $this->assertEquals('John', $array['firstName']);
        $this->assertEquals('Doe', $array['lastName']);
        $this->assertEquals('john@example.com', $array['email']);
        $this->assertEquals('+1-555-0100', $array['phoneNumber']);
        $this->assertEquals('Security Guard', $array['position']);
        $this->assertEquals('Night Shift', $array['department']);
        $this->assertEquals('2024-01-01', $array['startDate']);
        $this->assertEquals('active', $array['status']);

        // Assert all keys exist
        $this->assertArrayHasKey('employeeId', $array);
        $this->assertArrayHasKey('firstName', $array);
        $this->assertArrayHasKey('lastName', $array);
        $this->assertArrayHasKey('email', $array);
        $this->assertArrayHasKey('phoneNumber', $array);
        $this->assertArrayHasKey('position', $array);
        $this->assertArrayHasKey('department', $array);
        $this->assertArrayHasKey('startDate', $array);
        $this->assertArrayHasKey('status', $array);
    }
}
