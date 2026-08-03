<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $courses = \App\Models\Course::with('student')->get();

    return view('courses.index', compact('courses'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $students = \App\Models\Student::all();

    return view('courses.create', compact('students'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required',
        'course_name' => 'required',
        'teacher' => 'required',
        'credit_hours' => 'required|numeric',
    ]);

    \App\Models\Course::create([
        'student_id' => $request->student_id,
        'course_name' => $request->course_name,
        'teacher' => $request->teacher,
        'credit_hours' => $request->credit_hours,
    ]);

    return redirect()->route('courses.index')
                     ->with('success', 'Course added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        //
    }
}
