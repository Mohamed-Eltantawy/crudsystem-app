<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryMonth extends Model
{
    protected $fillable = ['month_name', 'is_open'];

    protected function casts(): array
    {
        return ['is_open' => 'boolean'];
    }

    public function salaries(): HasMany
    {
        return $this->hasMany(EmpSalary::class);
    }
}