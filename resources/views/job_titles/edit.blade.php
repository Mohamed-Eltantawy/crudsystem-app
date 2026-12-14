@extends('layouts.app')
@section('title', 'تعديل وظيفة')

@section('content')
<h3>تعديل وظيفة</h3>
<form action="{{ route('job-titles.update', $jobTitle) }}" method="POST">
    @csrf @method('PUT')
    @include('job_titles._form')
</form>
@endsection