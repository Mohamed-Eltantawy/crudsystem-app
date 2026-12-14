<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmpSalary;
use App\Models\JobTitle;
use App\Models\SalaryMonth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalarySheetController extends Controller
{
    // صفحة البحث
    public function search()
    {
        return view('editor.search', [
            'months'      => SalaryMonth::where('is_open', true)->latest()->get(),
            'branches'    => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'jobTitles'   => JobTitle::orderBy('name')->get(),
        ]);
    }

    // صفحة النتيجة
    public function results(Request $request)
    {
        $request->validate([
            'salary_month_id' => 'required|exists:salary_months,id',
            'branch_id'       => 'nullable|exists:branches,id',
            'department_id'   => 'nullable|exists:departments,id',
            'job_title_id'    => 'nullable|exists:job_titles,id',
            'name'            => 'nullable|string|max:100',
        ]);

        $salaryMonth = SalaryMonth::findOrFail($request->salary_month_id);
        abort_unless($salaryMonth->is_open, 403, 'هذا الشهر مقفول');

        $employees = Employee::with(['branch', 'department', 'jobTitle'])
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('job_title_id'), fn ($q) => $q->where('job_title_id', $request->job_title_id))
            ->when($request->filled('name'), fn ($q) => $q->where('name', 'like', '%' . $request->name . '%'))
            ->orderBy('name')
            ->get();

        $salaries = $salaryMonth->salaries()
            ->whereIn('employee_id', $employees->pluck('id'))
            ->pluck('salary_amount', 'employee_id');

        $noSalaryCount = $employees
            ->filter(fn ($e) => (float) $salaries->get($e->id, 0) == 0)
            ->count();

        return view('editor.results', compact('salaryMonth', 'employees', 'salaries', 'noSalaryCount'));
    }

    // حفظ المرتبات
    public function update(Request $request, SalaryMonth $salaryMonth)
    {
        abort_unless($salaryMonth->is_open, 403, 'هذا الشهر مقفول');

        $request->validate([
            'salaries'   => 'required|array',
            'salaries.*' => 'nullable|numeric|min:0|max:99999999',
        ]);

        $ids = Employee::whereIn('id', array_keys($request->salaries))->pluck('id');

        DB::transaction(function () use ($ids, $request, $salaryMonth) {
            foreach ($ids as $id) {
                EmpSalary::updateOrCreate(
                    ['employee_id' => $id, 'salary_month_id' => $salaryMonth->id],
                    ['salary_amount' => $request->salaries[$id] ?? 0]
                );
            }
        });

        return back()->with('success', 'تم حفظ المرتبات');
    }
}