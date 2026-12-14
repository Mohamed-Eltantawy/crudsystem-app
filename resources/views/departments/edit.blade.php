@extends('layouts.app')
@section('title', 'تعديل قسم')

@section('content')
<h3>تعديل قسم</h3>
<form action="{{ route('departments.update', $department) }}" method="POST">
    @csrf @method('PUT')
    @include('departments._form')
</form>
@endsection