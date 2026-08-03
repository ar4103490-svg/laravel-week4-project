@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-info text-white">
            <h3>Student Details</h3>
        </div>

        <div class="card-body">

            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Phone:</strong> {{ $student->phone }}</p>
            <p><strong>Age:</strong> {{ $student->age }}</p>
            <p><strong>Department:</strong> {{ $student->department }}</p>
            <p><strong>Address:</strong> {{ $student->address }}</p>

            <hr>

            <h4>Enrolled Courses</h4>

            @if($student->courses->count())

                <table class="table table-bordered table-striped mt-3">

                    <thead class="table-dark">
                        <tr>
                            <th>Course</th>
                            <th>Teacher</th>
                            <th>Credit Hours</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($student->courses as $course)

                        <tr>
                            <td>{{ $course->course_name }}</td>
                            <td>{{ $course->teacher }}</td>
                            <td>{{ $course->credit_hours }}</td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="alert alert-warning mt-3">
                    No courses assigned to this student.
                </div>

            @endif

            <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">
                Back
            </a>

        </div>

    </div>

</div>

</body>
</html>
@endsection