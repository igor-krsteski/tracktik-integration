<?php

namespace App\Validators;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Provider1EmployeeValidator
{
    public function validate(array $employees): void
    {
        if (empty($employees)) {
            throw ValidationException::withMessages([
                'employees' => ['At least one employee record is required.'],
            ]);
        }

        $allErrors = [];

        foreach ($employees as $index => $employee) {
            $validator = Validator::make($employee, [
                'emp_id' => 'required|string',
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'email_address' => 'required|email',
                'hire_date' => 'nullable|date',
                'employment_status' => 'nullable|in:active,inactive,terminated',
            ], [
                'emp_id.required' => "Employee #$index: Employee ID is required.",
                'first_name.required' => "Employee #$index: First name is required.",
                'last_name.required' => "Employee #$index: Last name is required.",
                'email_address.required' => "Employee #$index: Email address is required.",
                'email_address.email' => "Employee #$index: Email address must be valid.",
                'hire_date.date' => "Employee #$index: Hire date must be a valid date.",
                'employment_status.in' => "Employee #$index: Employment status must be either 'active', 'inactive', or 'terminated'.",
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->toArray();
                foreach ($errors as $field => $messages) {
                    foreach ($messages as $msg) {
                        $allErrors["employee_{$index}.{$field}"][] = $msg;
                    }
                }
            }
        }

        if (!empty($allErrors)) {
            throw ValidationException::withMessages($allErrors);
        }
    }
}
