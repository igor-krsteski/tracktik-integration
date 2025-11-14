<?php

namespace Tests\Unit\Mappers;

use Tests\TestCase;
use App\Services\Mapping\Provider2Mapper;
use App\DTO\EmployeeDTO;

class Provider2MapperTest extends TestCase
{
    public function test_it_maps_provider2_payload_to_employee_dto()
    {
        $payload = [
            'employee_number' => 'P2_001',
            'personal_info' => [
                'given_name' => 'Carol',
                'family_name' => 'Davis',
                'email' => 'carol.davis@provider2.com',
                'mobile' => '+1-555-0201',
            ],
            'work_info' => [
                'role' => 'Security Guard',
                'division' => 'Night Shift Security',
                'start_date' => '2024-02-01',
                'current_status' => 'employed',
            ],
        ];

        $mapper = new Provider2Mapper();
        $dto = $mapper->map($payload);

        // Assertions for all mapped fields
        $this->assertInstanceOf(EmployeeDTO::class, $dto);
        $this->assertEquals('P2_001', $dto->employeeId);
        $this->assertEquals('Carol', $dto->firstName);
        $this->assertEquals('Davis', $dto->lastName);
        $this->assertEquals('carol.davis@provider2.com', $dto->email);
        $this->assertEquals('+1-555-0201', $dto->phoneNumber);
        $this->assertEquals('Security Guard', $dto->position);
        $this->assertEquals('Night Shift Security', $dto->department);
        $this->assertEquals('2024-02-01', $dto->startDate);
        $this->assertEquals('active', $dto->status); 
    }
}
