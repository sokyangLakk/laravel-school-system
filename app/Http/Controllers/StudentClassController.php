<?php

namespace App\Http\Controllers;

use App\Models\StudentClass;
use Illuminate\Http\Request;

class StudentClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentClasses = StudentClass::all();
        return response()->json($studentClasses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'school_class_id' => 'required|exists:school_classes,id',
        ]);

        $studentClass = StudentClass::create($validated);
        return response()->json($studentClass, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentClass $studentClass)
    {
        return response()->json($studentClass);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentClass $studentClass)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentClass $studentClass)
    {
        $validated = $request->validate([
            'student_id' => 'sometimes|exists:students,id',
            'school_class_id' => 'sometimes|exists:school_classes,id',
        ]);

        $studentClass->update($validated);
        return response()->json($studentClass);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentClass $studentClass)
    {
        $studentClass->delete();
        return response()->json(null, 204);
    }
}
