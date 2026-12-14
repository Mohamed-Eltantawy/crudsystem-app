<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class FillEmployeeEmailsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Employee::whereNull('email')->get() as $employee) {
            $employee->email = "employee{$employee->id}@example.com";
            $employee->save();
        }
    }
}
