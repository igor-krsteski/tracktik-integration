<?php

namespace Tests\Feature\Controllers\Api\V1;

use Tests\TestCase;
use Mockery;
use App\Services\ProviderSyncService;
use App\Services\Mapping\Provider1Mapper;
use App\Http\Controllers\Api\V1\Provider1Controller;
use App\Validators\Provider1EmployeeValidator;
use App\Services\TrackTikService;
use App\DTO\EmployeeDTO;

class Provider1ControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    public function test_it_returns_successful_response()
    {
        $mockValidator = Mockery::mock(Provider1EmployeeValidator::class);
        $mockMapper = Mockery::mock(Provider1Mapper::class);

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
            ->with(Mockery::type('object'), 'provider1')
            ->andReturn(['success' => true]);

        $syncService = new ProviderSyncService($mockTrackTik);

        $this->app->bind(Provider1Controller::class, function () use ($syncService, $mockMapper, $mockValidator) {
            return new Provider1Controller($syncService, $mockMapper, $mockValidator);
        });

        $payload = [[
            'emp_id' => 'E123',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email_address' => 'john@example.com',
            'employment_status' => 'active',
            'hire_date' => '2024-01-01',
            'mobile_number' => '+1-555-0100',
            'position' => 'Security Guard',
            'department' => 'Night Shift'
        ]];

        $response = $this->postJson('/api/v1/provider1/employees', $payload);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    public function test_it_returns_validation_error_for_missing_field()
    {
        $payload = [
            [] // missing required fields
        ];

        $response = $this->postJson('/api/v1/provider1/employees', $payload);

        $response->assertStatus(422)
                 ->assertJsonStructure(['success', 'errors']);
    }
}
