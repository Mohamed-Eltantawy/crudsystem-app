<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmpSalary extends Model
{
    protected $fillable = ['employee_id', 'salary_month_id', 'salary_amount'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryMonth(): BelongsTo
    {
        return $this->belongsTo(SalaryMonth::class);
    }
}