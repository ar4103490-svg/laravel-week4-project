<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Edit Student</h3>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.update',$student->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name',$student->name) }}">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email',$student->email) }}">
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone',$student->phone) }}">
                </div>

                <div class="mb-3">
                    <label>Age</label>
                    <input
                        type="number"
                        name="age"
                        class="form-control"
                        value="{{ old('age',$student->age) }}">
                </div>

                <div class="mb-3">
                    <label>Department</label>
                    <input
                        type="text"
                        name="department"
                        class="form-control"
                        value="{{ old('department',$student->department) }}">
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea
                        name="address"
                        class="form-control"
                        rows="4">{{ old('address',$student->address) }}</textarea>
                </div>

                <button class="btn btn-success">
                    Update Student
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>