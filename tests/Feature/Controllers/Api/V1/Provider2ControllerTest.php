<?php

namespace Tests\Feature\Controllers\Api\V1;

use Tests\TestCase;
use Mockery;
use App\Services\ProviderSyncService;
use App\Services\Mapping\Provider2Mapper;
use App\Http\Controllers\Api\V1\Provider2Controller;
use App\Validators\Provider2EmployeeValidator;
use App\Services\TrackTikService;
use App\DTO\EmployeeDTO;

class Provider2ControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    public function test_it_returns_successful_response()
    {
        $mockValidator = Mockery::mock(Provider2EmployeeValidator::class);
        $mockMapper = Mockery::mock(Provider2Mapper::class);

        // Validator expectation
        $mockValidator->shouldReceive('validate')
            ->once()
            ->with(Mockery::type('array'))
            ->andReturnTrue();

        // Mapper expectation
        $mockMapper->shouldReceive('map')
            ->once()
            ->with(Mockery::type('array'))
            ->andReturn(new EmployeeDTO(
                'E123',         // employeeId
                'John',         // firstName
                'Doe',          // lastName
                'john@example.com', // email
                '+1-555-0100',  // phoneNumber
                'Security Guard', // position
                'Night Shift',  // department
                '2024-01-01',   // startDate
                'active'        // status
            ));

        // Provide real SyncService with mocked mapper
        $mockTrackTik = Mockery::mock(TrackTikService::class);
        $mockTrackTik->shouldReceive('sendEmployee')
            ->once()
            ->with(Mockery::type('object'), 'provider2')
            ->andReturn(['success' => true]);

        $syncService = new ProviderSyncService($mockTrackTik);

        $this->app->bind(Provider2Controller::class, function () use ($syncService, $mockMapper, $mockValidator) {
            return new Provider2Controller($syncService, $mockMapper, $mockValidator);
        });

        $payload = [[
            'employee_number' => 'P2_001',
            'personal_info' => [
                'given_name' => 'Carol',
                'family_name' => 'Davis',
                'email' => 'carol.davis@provider2.com',
                'mobile' => '+1-555-0201'
            ],
            'work_info' => [
                'role' => 'Security Guard',
                'division' => 'Night Shift Security',
                'start_date' => '2024-02-01',
                'current_status' => 'employed'
            ]
        ]];

        $response = $this->postJson('/api/v1/provider2/employees', $payload);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    public function test_it_returns_validation_error_for_missing_field()
    {
        $payload = [
            [] // missing required fields
        ];

        $response = $this->postJson('/api/v1/provider2/employees', $payload);

        $response->assertStatus(422)
                 ->assertJsonStructure(['success', 'errors']);
    }
}
