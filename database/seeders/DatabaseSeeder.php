<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = collect(['Engineering', 'Human Resources', 'Finance', 'Marketing'])
            ->mapWithKeys(fn ($name) => [$name => Department::firstOrCreate(['name' => $name])]);

        $designations = collect(['Software Engineer', 'HR Officer', 'Accountant', 'Marketing Executive'])
            ->mapWithKeys(fn ($title) => [$title => Designation::firstOrCreate(['title' => $title])]);

        $sample = [
            ['EMP-0001', 'Ayesha Khan', 'ayesha@example.com', '03001234567', 'Engineering', 'Software Engineer', '2024-02-12', 120000, 'active'],
            ['EMP-0002', 'Ali Raza', 'ali@example.com', '03011234567', 'Human Resources', 'HR Officer', '2023-08-01', 85000, 'active'],
            ['EMP-0003', 'Sara Ahmed', 'sara@example.com', '03021234567', 'Finance', 'Accountant', '2022-04-15', 95000, 'on_leave'],
        ];

        foreach ($sample as [$code, $name, $email, $phone, $department, $designation, $date, $salary, $status]) {
            Employee::firstOrCreate(
                ['employee_code' => $code],
                [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'department_id' => $departments[$department]->id,
                    'designation_id' => $designations[$designation]->id,
                    'joining_date' => $date,
                    'salary' => $salary,
                    'employment_status' => $status,
                ]
            );
        }
    }
}
