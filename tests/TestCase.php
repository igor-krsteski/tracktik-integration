<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Mockery;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Clean up Mockery and other resources after each test.
     */
    protected function tearDown(): void
    {
        Mockery::close(); // Ensures all mocks are cleared properly
        parent::tearDown();
    }
}
