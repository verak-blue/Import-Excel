<?php

namespace Tests\Feature;

use Database\Seeders\EmployeeSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EmployeeSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_adds_sample_employees_when_the_table_is_empty(): void
    {
        $this->seed(EmployeeSeeder::class);

        $this->assertDatabaseCount('employees', 10);
        $this->assertDatabaseHas('employees', [
            'employee_name' => 'Jordan Lee',
            'position' => 'Software Engineer',
            'department' => 'Engineering',
            'salary' => 92500,
            'join_date' => '2020-07-06',
        ]);
    }

    public function test_it_preserves_existing_employees_instead_of_adding_sample_rows(): void
    {
        DB::table('employees')->insert([
            'employee_name' => 'Existing Employee',
            'position' => 'Manager',
            'department' => 'Operations',
            'salary' => 100000,
            'join_date' => '2020-01-01',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->seed(EmployeeSeeder::class);

        $this->assertDatabaseCount('employees', 1);
        $this->assertDatabaseHas('employees', ['employee_name' => 'Existing Employee']);
    }
}
