@extends('layouts.app')
@section('title', 'مرتبات ' . $salaryMonth->month_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>مرتبات شهر {{ $salaryMonth->month_name }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('salary-months.export', $salaryMonth) }}" class="btn btn-success">تصدير Excel</a>
        <form action="{{ route('salary-months.send-emails', $salaryMonth) }}" method="POST"
              onsubmit="return confirm('هيتم إرسال المرتب لكل موظف على إيميله، متأكد؟')">
            @csrf
            <button class="btn btn-primary">إرسال بالإيميل</button>
        </form>
        <a href="{{ route('salary-months.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>

<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr><th>#</th><th>الموظف</th><th>الفرع</th><th>القسم</th><th>الوظيفة</th><th>الإيميل</th><th>المرتب</th></tr>
    </thead>
    <tbody>
    @foreach ($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->branch->name }}</td>
            <td>{{ $employee->department->name }}</td>
            <td>{{ $employee->jobTitle->name }}</td>
            <td>{{ $employee->email ?? '-' }}</td>
            <td>{{ number_format($salaries->get($employee->id, 0), 2) }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr class="table-dark">
            <th colspan="6">الإجمالي</th>
            <th>{{ number_format($total, 2) }}</th>
        </tr>
    </tfoot>
</table>
@endsection