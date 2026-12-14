<?php

namespace App\Exports;

use App\Models\Employee;
use App\Models\SalaryMonth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalaryMonthExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(private SalaryMonth $salaryMonth)
    {
    }

    public function collection()
    {
        $salaries = $this->salaryMonth->salaries()->pluck('salary_amount', 'employee_id');

        return Employee::orderBy('name')->get()->map(fn ($e) => [
            $e->name,
            (float) $salaries->get($e->id, 0),
        ]);
    }

    public function headings(): array
    {
        return ['اسم الموظف', 'المرتب'];
    }
}