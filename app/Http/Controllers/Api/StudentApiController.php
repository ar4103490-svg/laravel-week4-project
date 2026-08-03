<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    /**
     * Display all students.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');

        $allowedSorts = ['id', 'name', 'email', 'age', 'department'];

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }

        $students = Student::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $sortOrder)
            ->paginate(5);

        return response()->json([
            'success' => true,
            'message' => 'Students retrieved successfully.',
            'data' => StudentResource::collection($students),
            'pagination' => [
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
                'per_page' => $students->perPage(),
                'total' => $students->total(),
            ]
        ]);
    }

    /**
     * Store a new student.
     */
    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $student = Student::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Student created successfully.',
            'data' => new StudentResource($student)
        ], 201);
    }

    /**
     * Display a specific student.
     */
    public function show(Student $student)
    {
        return response()->json([
            'success' => true,
            'data' => new StudentResource($student)
        ], 200);
    }

    /**
     * Update a student.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully.',
            'data' => new StudentResource($student)
        ], 200);
    }

    /**
     * Delete a student.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully.'
        ], 200);
    }
}