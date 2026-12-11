<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Add sample employees for report generation.
     */
    public function run(): void
    {
        if (DB::table('employees')->exists()) {
            $this->command?->info('Employees already exist; sample rows were not added.');

            return;
        }

        $employees = [
            ['employee_name' => 'Avery Johnson', 'position' => 'Accountant', 'department' => 'Finance', 'salary' => 68000, 'join_date' => '2021-03-15'],
            ['employee_name' => 'Jordan Lee', 'position' => 'Software Engineer', 'department' => 'Engineering', 'salary' => 92500, 'join_date' => '2020-07-06'],
            ['employee_name' => 'Taylor Morgan', 'position' => 'HR Specialist', 'department' => 'Human Resources', 'salary' => 61500, 'join_date' => '2022-01-24'],
            ['employee_name' => 'Casey Patel', 'position' => 'Marketing Coordinator', 'department' => 'Marketing', 'salary' => 59000, 'join_date' => '2023-05-08'],
            ['employee_name' => 'Riley Chen', 'position' => 'Data Analyst', 'department' => 'Operations', 'salary' => 74500, 'join_date' => '2019-11-18'],
            ['employee_name' => 'Morgan Davis', 'position' => 'Sales Representative', 'department' => 'Sales', 'salary' => 57000, 'join_date' => '2024-02-12'],
            ['employee_name' => 'Jamie Kim', 'position' => 'Product Designer', 'department' => 'Product', 'salary' => 81000, 'join_date' => '2021-09-27'],
            ['employee_name' => 'Alex Rivera', 'position' => 'Customer Support Lead', 'department' => 'Customer Support', 'salary' => 64000, 'join_date' => '2018-06-11'],
            ['employee_name' => 'Sam Wilson', 'position' => 'Project Manager', 'department' => 'Operations', 'salary' => 87000, 'join_date' => '2020-12-01'],
            ['employee_name' => 'Quinn Brooks', 'position' => 'IT Support Specialist', 'department' => 'IT', 'salary' => 62500, 'join_date' => '2022-08-22'],
        ];
        $timestamp = now();

        $employees = array_map(
            static fn (array $employee): array => array_merge($employee, [
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]),
            $employees
        );

        DB::table('employees')->insert($employees);

        $this->command?->info('Added 10 sample employees for report generation.');
    }
}
