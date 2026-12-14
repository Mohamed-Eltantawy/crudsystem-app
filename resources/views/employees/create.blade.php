@extends('layouts.app')
@section('title', 'موظف جديد')

@section('content')
<h3>موظف جديد</h3>
<form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('employees._form')
</form>
@endsection