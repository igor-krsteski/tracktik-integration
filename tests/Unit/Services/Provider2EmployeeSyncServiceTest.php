<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\DTO\EmployeeDTO;
use App\Services\ProviderSyncService;
use App\Services\TrackTikService;
use App\Services\Mapping\Provider2Mapper;
use Mockery;

class Provider2EmployeeSyncServiceTest extends TestCase
{
    public function test_it_calls_tracktik_service_with_mapped_employee()
    {
        $mockMapper = Mockery::mock(Provider2Mapper::class);
        $mockTrackTik = Mockery::mock(TrackTikService::class);

        $mockMapper->shouldReceive('map')
            ->once()
            ->with(['employee_number' => 'E123'])
            ->andReturn(new EmployeeDTO(
                'E123',          // employeeId
                'John',          // firstName
                'Doe',           // lastName
                'john@doe.com',  // email
                '+123456',       // phoneNumber
                'Guard',         // position
                'Security',      // department
                '2024-01-01',    // startDate
                'active'         // status
            ));

        $mockTrackTik->shouldReceive('sendEmployee')
            ->once()
            ->with(Mockery::type('object'), 'provider2')
            ->andReturn(['success' => true]);

        $service = new ProviderSyncService($mockTrackTik);

        $result = $service->syncEmployee(['employee_number' => 'E123'], $mockMapper, 'provider2');
        $this->assertTrue($result['success']);
    }
}
