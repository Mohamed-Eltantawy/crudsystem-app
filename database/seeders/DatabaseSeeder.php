<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // اليوزرز
        foreach ([
            ['Admin', 'admin@test.com', 'admin'],
            ['Salary Editor', 'salary@test.com', 'salary_editor'],
        ] as [$name, $email, $role]) {
            $user = new User();
            $user->name = $name;
            $user->email = $email;
            $user->password = Hash::make('password');
            $user->role = $role;
            $user->save();
        }

        // 3 فروع
        $branches = collect([
            ['فرع القاهرة', 'مدينة نصر، القاهرة'],
            ['فرع الإسكندرية', 'سموحة، الإسكندرية'],
            ['فرع الجيزة', 'الدقي، الجيزة'],
        ])->map(fn ($b) => Branch::create(['name' => $b[0], 'address' => $b[1]]));

        // 3 أقسام
        $departments = collect(['المبيعات', 'الصيانة', 'الإدارة'])
            ->map(fn ($n) => Department::create(['name' => $n]));

        // 3 وظائف
        $jobTitles = collect(['فني صيانة', 'مندوب مبيعات', 'محاسب'])
            ->map(fn ($n) => JobTitle::create(['name' => $n]));

        // 15 موظف
        for ($i = 1; $i <= 15; $i++) {
            Employee::create([
                'name'          => "موظف $i",
                'phone'         => '010' . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
                'branch_id'     => $branches->random()->id,
                'department_id' => $departments->random()->id,
                'job_title_id'  => $jobTitles->random()->id,
            ]);
        }
    }
}