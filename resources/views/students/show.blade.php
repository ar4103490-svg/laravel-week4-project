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

<a href="{{ route('students.index') }}" class="btn btn-secondary">

Back

</a>

</div>

</div>

</div>

</body>

</html>