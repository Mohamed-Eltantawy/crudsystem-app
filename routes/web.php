<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobTitleController;
use App\Http\Controllers\SalaryMonthController;
use App\Http\Controllers\SalarySheetController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('branches.index')
            : redirect()->route('editor.search');
    })->name('home');

    // ===== الأدمن =====
    Route::middleware('role:admin')->group(function () {
        Route::resource('branches', BranchController::class)->except('show');
        Route::resource('departments', DepartmentController::class)->except('show');
        Route::resource('job-titles', JobTitleController::class)->except('show')
            ->parameters(['job-titles' => 'jobTitle']);
        Route::resource('employees', EmployeeController::class)->except('show');

        Route::get('salary-months', [SalaryMonthController::class, 'index'])->name('salary-months.index');
        Route::post('salary-months', [SalaryMonthController::class, 'store'])->name('salary-months.store');
        Route::patch('salary-months/{salaryMonth}/toggle', [SalaryMonthController::class, 'toggle'])
            ->name('salary-months.toggle');
        Route::get('salary-months/{salaryMonth}', [SalaryMonthController::class, 'show'])->name('salary-months.show');
        Route::get('salary-months/{salaryMonth}/export', [SalaryMonthController::class, 'export'])->name('salary-months.export');
        Route::post('salary-months/{salaryMonth}/send-emails', [SalaryMonthController::class, 'sendEmails'])->name('salary-months.send-emails');    
    });

    // ===== الـ Salary Editor =====
    Route::middleware('role:salary_editor')->prefix('editor')->name('editor.')->group(function () {
        Route::get('search', [SalarySheetController::class, 'search'])->name('search');
        Route::get('results', [SalarySheetController::class, 'results'])->name('results');
        Route::put('salaries/{salaryMonth}', [SalarySheetController::class, 'update'])->name('update');
    });
});