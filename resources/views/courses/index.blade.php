@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
@extends('layouts.app')

@section('content')

<h2>Courses</h2>

<a href="{{ route('courses.create') }}"
class="btn btn-primary mb-3">

Add Course

</a>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Student</th>
<th>Course</th>
<th>Teacher</th>
<th>Credit Hours</th>

</tr>

@foreach($courses as $course)

<tr>

<td>{{ $course->id }}</td>

<td>{{ $course->student->name }}</td>

<td>{{ $course->course_name }}</td>

<td>{{ $course->teacher }}</td>

<td>{{ $course->credit_hours }}</td>

</tr>

@endforeach

</table>

@endsection