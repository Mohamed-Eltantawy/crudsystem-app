@extends('layouts.app')
@section('title', 'الموظفين')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>الموظفين</h3>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">+ موظف جديد</a>
</div>

<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>#</th><th>الصورة</th><th>الاسم</th><th>التليفون</th>
            <th>الفرع</th><th>القسم</th><th>الوظيفة</th><th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>
                @if ($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}" width="50" height="50"
                         class="rounded-circle object-fit-cover">
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->phone }}</td>
            <td>{{ $employee->branch->name }}</td>
            <td>{{ $employee->department->name }}</td>
            <td>{{ $employee->jobTitle->name }}</td>
            <td>
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning">تعديل</a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('متأكد من الحذف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center">لا توجد بيانات</td></tr>
    @endforelse
    </tbody>
</table>

{{ $employees->links() }}
@endsection