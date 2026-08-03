@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Add Student</h3>
        </div>

        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter student name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number">
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input
                        type="number"
                        name="age"
                        class="form-control"
                        value="{{ old('age') }}"
                        placeholder="Enter age">
                </div>

                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <input
                        type="text"
                        name="department"
                        class="form-control"
                        value="{{ old('department') }}"
                        placeholder="Enter department">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea
                        name="address"
                        class="form-control"
                        rows="4"
                        placeholder="Enter address">{{ old('address') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Student Image</label>
                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept="image/*">
                </div>

                <button type="submit" class="btn btn-success">
                    Save Student
                </button>

                <button type="reset" class="btn btn-secondary">
                    Reset
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
@endsection