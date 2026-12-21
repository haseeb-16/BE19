<?php

namespace App\Http\Requests;

use App\Rules\ValidEmployeeCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employee = $this->route('employee');
        $employeeId = $employee instanceof \App\Models\Employee ? $employee->id : $employee;

        return [
            'employee_code' => ['required', 'string', 'max:20', Rule::unique('employees', 'employee_code')->ignore($employeeId), new ValidEmployeeCode],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150', Rule::unique('employees', 'email')->ignore($employeeId)],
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
            'employee_code.unique' => 'This employee code belongs to another employee.',
            'email.unique' => 'This email address is already assigned to another employee.',
            'department_id.exists' => 'The selected department does not exist.',
            'designation_id.exists' => 'The selected designation does not exist.',
            'phone.regex' => 'Enter a valid phone number.',
            'joining_date.before_or_equal' => 'The joining date cannot be in the future.',
            'salary.min' => 'Salary cannot be negative.',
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
