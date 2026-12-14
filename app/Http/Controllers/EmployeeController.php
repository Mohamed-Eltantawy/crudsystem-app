<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['branch', 'department', 'jobTitle'])
            ->latest()
            ->paginate(10);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'تم إضافة الموظف');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', array_merge(
            $this->formData(),
            compact('employee')
        ));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, $employee);

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'تم تعديل الموظف');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'تم حذف الموظف');
    }

    private function formData(): array
    {
        return [
            'branches'    => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'jobTitles'   => JobTitle::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request, ?Employee $employee = null): array
{
    return $request->validate([
        'name'          => 'required|string|max:255',
        'phone'         => 'required|string|max:20',
        'email'         => ['nullable', 'email', 'max:255', \Illuminate\Validation\Rule::unique('employees', 'email')->ignore($employee?->id)],
        'branch_id'     => 'required|exists:branches,id',
        'department_id' => 'required|exists:departments,id',
        'job_title_id'  => 'required|exists:job_titles,id',
        'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);
}
}