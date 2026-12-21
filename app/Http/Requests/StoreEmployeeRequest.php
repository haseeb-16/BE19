<?php

namespace App\Http\Requests;

use App\Rules\ValidEmployeeCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_code' => ['required', 'string', 'max:20', 'unique:employees,employee_code', new ValidEmployeeCode],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:employees,email'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9\s\-()]{7,19}$/'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'designation_id' => ['required', 'integer', 'exists:designations,id'],
            'joining_date' => ['required', 'date', 'before_or_equal:today'],
            'salary' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'employment_status' => ['required', Rule::in(['active', 'inactive', 'on_leave'])],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_code.required' => 'Please enter an employee code.',
            'employee_code.unique' => 'This employee code is already in use.',
            'name.required' => 'Employee name is required.',
            'name.min' => 'The employee name must contain at least 2 characters.',
            'email.required' => 'An email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already assigned to another employee.',
            'phone.required' => 'A phone number is required.',
            'phone.regex' => 'Enter a valid phone number (digits, spaces, +, hyphens or parentheses).',
            'department_id.required' => 'Please select a department.',
            'department_id.exists' => 'The selected department does not exist.',
            'designation_id.required' => 'Please select a designation.',
            'designation_id.exists' => 'The selected designation does not exist.',
            'joining_date.required' => 'Please provide the joining date.',
            'joining_date.before_or_equal' => 'The joining date cannot be in the future.',
            'salary.required' => 'Please enter the employee salary.',
            'salary.numeric' => 'Salary must be a number.',
            'salary.min' => 'Salary cannot be negative.',
            'employment_status.required' => 'Please select an employment status.',
            'employment_status.in' => 'Choose Active, Inactive, or On Leave.',
        ];
    }

    public function attributes(): array
    {
        return [
            'employee_code' => 'employee code',
            'department_id' => 'department',
            'designation_id' => 'designation',
            'joining_date' => 'joining date',
            'employment_status' => 'employment status',
        ];
    }
}
