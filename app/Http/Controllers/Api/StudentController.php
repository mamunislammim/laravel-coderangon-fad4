<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Show all students
     */
    public function index()
    {
        return response()->json(Student::all());
    }

    /**
     * Store a new student
     */
    public function store(Request $request)
    {
        // ✅ Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|unique:students,student_id',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|unique:students,email',
            'batch' => 'required|string',
            'course' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        // ✅ Encrypt password before saving
        $validated['password'] = Hash::make($validated['password']);

        // ✅ Save to database
        $student = Student::create($validated);

        // ✅ Return JSON response
        return response()->json($student, 201);
    }

    /**
     * Show single student by ID
     */
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    /**
     * Update student info
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return response()->json($student);
    }

    /**
     * Delete a student
     */
    public function destroy($id)
    {
        Student::destroy($id);
        return response()->json(['message' => 'Student deleted successfully']);
    }
}
