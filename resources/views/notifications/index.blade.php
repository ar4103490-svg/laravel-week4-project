@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Notifications</h2>

        <form action="{{ route('notifications.read') }}" method="POST">
            @csrf

            <button class="btn btn-success">
                Mark All as Read
            </button>

        </form>

    </div>

    @forelse(auth()->user()->notifications as $notification)

        <div class="card mb-3">

            <div class="card-body">

                @if($notification->read_at)

                    <span class="badge bg-secondary">
                        Read
                    </span>

                @else

                    <span class="badge bg-danger">
                        Unread
                    </span>

                @endif

                <h5 class="mt-2">
                    {{ $notification->data['message'] }}
                </h5>

                <p>
                    Student:
                    <strong>{{ $notification->data['student_name'] }}</strong>
                </p>

                <small class="text-muted">
                    {{ $notification->created_at->diffForHumans() }}
                </small>

            </div>

        </div>

    @empty

        <div class="alert alert-info">
            No notifications found.
        </div>

    @endforelse

</div>

@endsection