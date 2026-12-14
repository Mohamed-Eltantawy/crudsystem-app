@extends('layouts.app')
@section('title', 'الأقسام')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>الأقسام</h3>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">+ قسم جديد</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr><th>#</th><th>الاسم</th><th>إجراءات</th></tr>
    </thead>
    <tbody>
    @forelse ($departments as $department)
        <tr>
            <td>{{ $department->id }}</td>
            <td>{{ $department->name }}</td>
            <td>
                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-warning">تعديل</a>
                <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('متأكد من الحذف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center">لا توجد بيانات</td></tr>
    @endforelse
    </tbody>
</table>

{{ $departments->links() }}
@endsection