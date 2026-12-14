@extends('layouts.app')
@section('title', 'الوظائف')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>الوظائف</h3>
    <a href="{{ route('job-titles.create') }}" class="btn btn-primary">+ وظيفة جديدة</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr><th>#</th><th>الاسم</th><th>إجراءات</th></tr>
    </thead>
    <tbody>
    @forelse ($jobTitles as $jobTitle)
        <tr>
            <td>{{ $jobTitle->id }}</td>
            <td>{{ $jobTitle->name }}</td>
            <td>
                <a href="{{ route('job-titles.edit', $jobTitle) }}" class="btn btn-sm btn-warning">تعديل</a>
                <form action="{{ route('job-titles.destroy', $jobTitle) }}" method="POST" class="d-inline"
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

{{ $jobTitles->links() }}
@endsection