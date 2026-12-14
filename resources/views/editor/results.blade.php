@extends('layouts.app')
@section('title', 'نتيجة البحث')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>مرتبات شهر {{ $salaryMonth->month_name }}</h3>
    <a href="{{ route('editor.search') }}" class="btn btn-secondary">بحث جديد</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">فيه قيمة غير صحيحة، اتأكد إن كل المرتبات أرقام.</div>
@endif

@if ($employees->isEmpty())
    <div class="alert alert-warning">لا يوجد موظفين مطابقين للبحث.</div>
@else
    <div class="alert alert-info">
        عدد النتائج: <strong>{{ $employees->count() }}</strong>
        &nbsp;|&nbsp;
        لم يُحدد لهم مرتب بعد: <strong>{{ $noSalaryCount }}</strong>
    </div>

    <form action="{{ route('editor.update', $salaryMonth) }}" method="POST">
        @csrf @method('PUT')

        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>الموظف</th><th>الفرع</th><th>القسم</th><th>الوظيفة</th>
                    <th style="width:180px">المرتب</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->branch->name }}</td>
                    <td>{{ $employee->department->name }}</td>
                    <td>{{ $employee->jobTitle->name }}</td>
                    <td>
                        <input type="text" inputmode="decimal" autocomplete="off"
                         name="salaries[{{ $employee->id }}]"
                         value="{{ old('salaries.' . $employee->id, $salaries->get($employee->id, 0)) }}"
                         onfocus="this.select()"
                         class="form-control">
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <button class="btn btn-primary">تحديث المرتبات</button>
    </form>
@endif
@endsection