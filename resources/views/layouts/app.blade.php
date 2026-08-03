<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="{{ route('students.index') }}">
            Student Management System
        </a>

        <div class="d-flex align-items-center">

            <a href="{{ route('students.index') }}" class="btn btn-outline-light me-2">
                Students
            </a>

            <a href="{{ route('courses.index') }}" class="btn btn-outline-light me-2">
                Courses
            </a>

            <a href="{{ route('notifications.index') }}" class="btn btn-outline-warning position-relative me-3">
                🔔 Notifications

                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif

            </a>

            @auth

                <span class="text-white me-3">
                    Welcome, {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>

            @endauth

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>