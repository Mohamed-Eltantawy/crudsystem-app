@extends('layouts.app')
@section('title', 'وظيفة جديدة')

@section('content')
<h3>وظيفة جديدة</h3>
<form action="{{ route('job-titles.store') }}" method="POST">
    @csrf
    @include('job_titles._form')
</form>
@endsection