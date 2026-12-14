<?php

namespace App\Http\Controllers;

use App\Exports\SalaryMonthExport;
use App\Mail\SalaryMonthMail;
use App\Models\Employee;
use App\Models\SalaryMonth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class SalaryMonthController extends Controller
{
    public function index()
    {
        $months = SalaryMonth::latest()->get();
        return view('salary_months.index', compact('months'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ]);

        $name = Carbon::createFromFormat('!Y-m', $request->month)->format('M-Y'); // Nov-2026

        if (SalaryMonth::where('month_name', $name)->exists()) {
            return back()->with('error', 'الشهر ده موجود بالفعل');
        }

        SalaryMonth::create(['month_name' => $name, 'is_open' => false]);

        return back()->with('success', 'تم إضافة الشهر');
    }

    public function toggle(SalaryMonth $salaryMonth)
    {
        $salaryMonth->update(['is_open' => ! $salaryMonth->is_open]);

        return back()->with('success', $salaryMonth->is_open ? 'تم فتح الشهر' : 'تم قفل الشهر');
    }

    // ===== الجديد =====

    public function show(SalaryMonth $salaryMonth)
    {
        $employees = Employee::with(['branch', 'department', 'jobTitle'])->orderBy('name')->get();
        $salaries  = $salaryMonth->salaries()->pluck('salary_amount', 'employee_id');
        $total     = $salaries->sum();

        return view('salary_months.show', compact('salaryMonth', 'employees', 'salaries', 'total'));
    }

    public function export(SalaryMonth $salaryMonth)
    {
        return Excel::download(
            new SalaryMonthExport($salaryMonth),
            'salary-' . $salaryMonth->month_name . '.xlsx'
        );
    }

    public function sendEmails(SalaryMonth $salaryMonth)
    {
        $salaries  = $salaryMonth->salaries()->pluck('salary_amount', 'employee_id');
        $employees = Employee::whereNotNull('email')->get();
        $skipped   = Employee::whereNull('email')->count();

        foreach ($employees as $employee) {
            Mail::to($employee->email)->queue(
                new SalaryMonthMail($employee, $salaryMonth, (float) $salaries->get($employee->id, 0))
            );
        }

        $message = "تم وضع {$employees->count()} رسالة في الطابور";
        if ($skipped) {
            $message .= " (تم تخطي {$skipped} موظف بدون إيميل)";
        }

        return back()->with('success', $message);
    }
}