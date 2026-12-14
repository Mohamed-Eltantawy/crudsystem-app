<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class UpdateEmployeeNamesSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'محمد السيد', 'أحمد علي', 'محمود حسن', 'مصطفى إبراهيم', 'عمر خالد',
            'يوسف عادل', 'كريم سعيد', 'طارق محمود', 'هشام فتحي', 'إسلام رمضان',
            'علي عبد الله', 'حسام ناصر', 'ياسر مصطفى', 'خالد أحمد', 'عمرو سمير',
        ];

        foreach (Employee::orderBy('id')->get() as $i => $employee) {
            if (isset($names[$i])) {
                $employee->name = $names[$i];
                $employee->save();
            }
        }
    }
}
