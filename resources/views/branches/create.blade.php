@extends('layouts.app')
@section('title', 'فرع جديد')

@section('content')
<h3>فرع جديد</h3>
<form action="{{ route('branches.store') }}" method="POST">
    @csrf
    @include('branches._form')
</form>
@endsection