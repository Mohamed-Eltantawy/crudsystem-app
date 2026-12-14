@extends('layouts.app')
@section('title', 'شهور المرتبات')

@section('content')
<h3 class="mb-3">شهور المرتبات</h3>

<form action="{{ route('salary-months.store') }}" method="POST" class="row g-2 mb-4">
    @csrf
    <div class="col-auto">
        <input type="month" name="month" class="form-control @error('month') is-invalid @enderror"
               value="{{ old('month') }}">
        @error('month') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">+ إضافة شهر</button>
    </div>
</form>

<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr><th>#</th><th>الشهر</th><th>الحالة</th><th>إجراء</th></tr>
    </thead>
    <tbody>
    @forelse ($months as $month)
        <tr>
            <td>{{ $month->id }}</td>
            <td>{{ $month->month_name }}</td>
            <td>
                @if ($month->is_open)
                    <span class="badge bg-success">مفتوح</span>
                @else
                    <span class="badge bg-secondary">مقفول</span>
                @endif
            </td>
            <td>
                <a href="{{ route('salary-months.show', $month) }}" class="btn btn-sm btn-info">عرض المرتبات</a>
                <form action="{{ route('salary-months.toggle', $month) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm {{ $month->is_open ? 'btn-danger' : 'btn-success' }}">
                        {{ $month->is_open ? 'قفل الشهر' : 'فتح الشهر' }}
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">لا توجد شهور</td></tr>
    @endforelse
    </tbody>
</table>
@endsection