<?php

namespace App\Http\Controllers;

use App\Models\JobTitle;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class JobTitleController extends Controller
{
    public function index()
    {
        $jobTitles = JobTitle::latest()->paginate(10);
        return view('job_titles.index', compact('jobTitles'));
    }

    public function create()
    {
        return view('job_titles.create');
    }

    public function store(Request $request)
    {
        JobTitle::create($this->validated($request));
        return redirect()->route('job-titles.index')->with('success', 'تم إضافة الوظيفة');
    }

    public function edit(JobTitle $jobTitle)
    {
        return view('job_titles.edit', compact('jobTitle'));
    }

    public function update(Request $request, JobTitle $jobTitle)
    {
        $jobTitle->update($this->validated($request));
        return redirect()->route('job-titles.index')->with('success', 'تم تعديل الوظيفة');
    }

    public function destroy(JobTitle $jobTitle)
    {
        try {
            $jobTitle->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'لا يمكن حذف الوظيفة لأنها مرتبطة بموظفين');
        }
        return redirect()->route('job-titles.index')->with('success', 'تم حذف الوظيفة');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
        ]);
    }
}