@extends('layouts.app')
@section('title', 'تعديل فرع')

@section('content')
<h3>تعديل فرع</h3>
<form action="{{ route('branches.update', $branch) }}" method="POST">
    @csrf @method('PUT')
    @include('branches._form')
</form>
@endsection