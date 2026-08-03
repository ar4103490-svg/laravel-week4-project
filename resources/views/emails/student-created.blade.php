<!DOCTYPE html>
<html>
<head>
    <title>Student Added</title>
</head>
<body>

    <h2>Student Added Successfully</h2>

    <p>A new student has been added to the Student Management System.</p>

    <hr>

    <p><strong>Name:</strong> {{ $student->name }}</p>

    <p><strong>Email:</strong> {{ $student->email }}</p>

    <p><strong>Phone:</strong> {{ $student->phone }}</p>

    <p><strong>Department:</strong> {{ $student->department }}</p>

    <p><strong>Age:</strong> {{ $student->age }}</p>

    <p><strong>Address:</strong> {{ $student->address }}</p>

    <hr>

    <p>Thank you for using the Student Management System.</p>

</body>
</html>