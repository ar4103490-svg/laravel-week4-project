@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        <h3>Add Course</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('courses.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Student</label>

                <select name="student_id" class="form-select">

                    @foreach($students as $student)

                        <option value="{{ $student->id }}">
                            {{ $student->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Course Name</label>

                <input
                    type="text"
                    name="course_name"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Teacher</label>

                <input
                    type="text"
                    name="teacher"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Credit Hours</label>

                <input
                    type="number"
                    name="credit_hours"
                    class="form-control">
            </div>

            <button class="btn btn-success">
                Save Course
            </button>

            <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>

</div>

@endsection