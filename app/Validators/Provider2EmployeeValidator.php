<?php

namespace App\Validators;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Provider2EmployeeValidator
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
                'employee_number' => 'required|string',
                'personal_info.given_name' => 'required|string',
                'personal_info.family_name' => 'required|string',
                'personal_info.email' => 'required|email',
                'work_info.start_date' => 'nullable|date',
                'work_info.current_status' => 'nullable|in:employed,terminated,on_leave',
            ], [
                'employee_number.required' => "Employee #$index: Employee number is required.",
                'personal_info.given_name.required' => "Employee #$index: Given name is required.",
                'personal_info.family_name.required' => "Employee #$index: Family name is required.",
                'personal_info.email.required' => "Employee #$index: Email address is required.",
                'personal_info.email.email' => "Employee #$index: Email address must be valid.",
                'work_info.start_date.date' => "Employee #$index: Start date must be a valid date.",
                'employment.status.in''work_info.current_status.in' => "Employee #$index: Status must be either 'employed', 'terminated', or 'on_leave'.",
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
