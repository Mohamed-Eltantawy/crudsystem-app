@extends('layouts.app')
@section('title', 'تعديل موظف')

@section('content')
<h3>تعديل موظف</h3>
<form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('employees._form')
</form>
@endsection