<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $search = $request->search;

    $students = Student::where('name', 'like', "%$search%")
        ->orWhere('email', 'like', "%$search%")
        ->paginate(10);

    return view('students.index', compact('students', 'search'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students,email',
        'phone' => 'required',
        'age' => 'required|numeric',
        'department' => 'required',
        'address' => 'required',
    ]);

    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'age' => $request->age,
        'department' => $request->department,
        'address' => $request->address,
    ]);

    return redirect()->route('students.index')
                     ->with('success', 'Student added successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
{
    return view('students.show', compact('student'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
{
    return view('students.edit', compact('student'));
}

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Student $student)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'phone' => 'required',
        'age' => 'required|numeric',
        'department' => 'required',
        'address' => 'required',
    ]);

    $student->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'age' => $request->age,
        'department' => $request->department,
        'address' => $request->address,
    ]);

    return redirect()->route('students.index')
                     ->with('success','Student updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
{
    $student->delete();

    return redirect()->route('students.index')
                     ->with('success','Student deleted successfully.');
}
}
