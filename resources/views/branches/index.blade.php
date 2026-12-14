@extends('layouts.app')
@section('title', 'الفروع')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>الفروع</h3>
    <a href="{{ route('branches.create') }}" class="btn btn-primary">+ فرع جديد</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr><th>#</th><th>الاسم</th><th>العنوان</th><th>إجراءات</th></tr>
    </thead>
    <tbody>
    @forelse ($branches as $branch)
        <tr>
            <td>{{ $branch->id }}</td>
            <td>{{ $branch->name }}</td>
            <td>{{ $branch->address }}</td>
            <td>
                <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-warning">تعديل</a>
                <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('متأكد من الحذف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">لا توجد بيانات</td></tr>
    @endforelse
    </tbody>
</table>

{{ $branches->links() }}
@endsection