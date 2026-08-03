@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Student List</h2>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Add Student
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('students.index') }}" method="GET" class="row mb-3">

        <div class="col-md-4">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by Name or Email"
                value="{{ $search }}">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">
                Search
            </button>
        </div>

    </form>

    <div class="d-flex justify-content-center mb-3">
        {{ $students->links() }}
    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Department</th>
                <th>Address</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($students as $student)

            <tr>

                <td>{{ $student->id }}</td>

                <td>
                    @if($student->image)
                        <img src="{{ asset('storage/' . $student->image) }}"
                             width="70"
                             height="70"
                             class="rounded-circle">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>

                <td>{{ $student->name }}</td>

                <td>{{ $student->email }}</td>

                <td>{{ $student->phone }}</td>

                <td>{{ $student->age }}</td>

                <td>{{ $student->department }}</td>

                <td>{{ $student->address }}</td>

                <td>

                    <a href="{{ route('students.show', $student->id) }}"
                       class="btn btn-info btn-sm">
                        View
                    </a>

                    <a href="{{ route('students.edit', $student->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('students.destroy', $student->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this student?')">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="9" class="text-center">
                    No students found.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>
@endsection