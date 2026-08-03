<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return redirect()->route('students.index');
    })->name('dashboard');

    // Student Routes
    Route::resource('students', StudentController::class);

    // Course Routes
    Route::resource('courses', CourseController::class);

    // Notifications Page
    Route::get('/notifications', function () {
        return view('notifications.index');
    })->name('notifications.index');

    // Mark All Notifications as Read
    Route::post('/notifications/read', function () {
        auth()->user()?->unreadNotifications->markAsRead();

        return redirect()->back();
    })->name('notifications.read');
});