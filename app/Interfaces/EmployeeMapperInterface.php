<?php

namespace App\Interfaces;

use App\DTO\EmployeeDTO;

interface EmployeeMapperInterface
{
    public function map(array $employee): EmployeeDTO;
}
