<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->paginate(10);
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));
        return redirect()->route('departments.index')->with('success', 'تم إضافة القسم');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request));
        return redirect()->route('departments.index')->with('success', 'تم تعديل القسم');
    }

    public function destroy(Department $department)
    {
        try {
            $department->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'لا يمكن حذف القسم لأنه مرتبط بموظفين');
        }
        return redirect()->route('departments.index')->with('success', 'تم حذف القسم');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
        ]);
    }
}
