@extends('layouts.app')
@section('title', 'قسم جديد')

@section('content')
<h3>قسم جديد</h3>
<form action="{{ route('departments.store') }}" method="POST">
    @csrf
    @include('departments._form')
</form>
@endsection