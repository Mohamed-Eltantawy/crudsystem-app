<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->paginate(10);
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        Branch::create($this->validated($request));
        return redirect()->route('branches.index')->with('success', 'تم إضافة الفرع');
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $branch->update($this->validated($request));
        return redirect()->route('branches.index')->with('success', 'تم تعديل الفرع');
    }

    public function destroy(Branch $branch)
    {
        try {
            $branch->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'لا يمكن حذف الفرع لأنه مرتبط بموظفين');
        }
        return redirect()->route('branches.index')->with('success', 'تم حذف الفرع');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);
    }
}