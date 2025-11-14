<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\DTO\EmployeeDTO;
use App\Services\ProviderSyncService;
use App\Services\TrackTikService;
use App\Services\Mapping\Provider1Mapper;
use Mockery;

class Provider1EmployeeSyncServiceTest extends TestCase
{
    public function test_it_calls_tracktik_service_with_mapped_employee()
    {
        $mockMapper = Mockery::mock(Provider1Mapper::class);
        $mockTrackTik = Mockery::mock(TrackTikService::class);

        $mockMapper->shouldReceive('map')
            ->once()
            ->with(['emp_id' => 'E123'])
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
            ->with(Mockery::type('object'), 'provider1')
            ->andReturn(['success' => true]);

        $service = new ProviderSyncService($mockTrackTik);

        $result = $service->syncEmployee(['emp_id' => 'E123'], $mockMapper, 'provider1');
        $this->assertTrue($result['success']);
    }
}
