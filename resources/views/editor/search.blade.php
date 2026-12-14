@extends('layouts.app')
@section('title', 'بحث عن موظف')

@section('content')
<h3 class="mb-3">بحث عن موظف</h3>

@if ($errors->any())
    <div class="alert alert-danger">من فضلك اختر الشهر وتأكد من البيانات.</div>
@endif

@if ($months->isEmpty())
    <div class="alert alert-info">لا يوجد شهر مفتوح حالياً. تواصل مع الأدمن.</div>
@else
<form action="{{ route('editor.results') }}" method="GET">
    <div class="mb-3">
        <label class="form-label">الشهر</label>
        <select name="salary_month_id" class="form-select" required>
            @foreach ($months as $month)
                <option value="{{ $month->id }}" @selected(old('salary_month_id') == $month->id)>
                    {{ $month->month_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">الفرع</label>
        <select name="branch_id" class="form-select">
            <option value="">الكل</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">القسم</label>
        <select name="department_id" class="form-select">
            <option value="">الكل</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}">{{ $department->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">الوظيفة</label>
        <select name="job_title_id" class="form-select">
            <option value="">الكل</option>
            @foreach ($jobTitles as $jobTitle)
                <option value="{{ $jobTitle->id }}">{{ $jobTitle->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">الاسم (جزء منه)</label>
        <input type="text" name="name" class="form-control" placeholder="مثال: محمد">
    </div>

    <button class="btn btn-primary">بحث</button>
</form>
@endif
@endsection