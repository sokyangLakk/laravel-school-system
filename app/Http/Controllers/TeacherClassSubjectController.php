<?php

namespace App\Http\Controllers;

use App\Models\TeacherClassSubject;
use Illuminate\Http\Request;

class TeacherClassSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assignments = TeacherClassSubject::all();
        return response()->json($assignments);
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
            'teacher_id' => 'required|exists:teachers,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $assignment = TeacherClassSubject::create($validated);
        return response()->json($assignment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(TeacherClassSubject $teacherClassSubject)
    {
        return response()->json($teacherClassSubject);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeacherClassSubject $teacherClassSubject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TeacherClassSubject $teacherClassSubject)
    {
        $validated = $request->validate([
            'teacher_id' => 'sometimes|exists:teachers,id',
            'school_class_id' => 'sometimes|exists:school_classes,id',
            'subject_id' => 'sometimes|exists:subjects,id',
        ]);

        $teacherClassSubject->update($validated);
        return response()->json($teacherClassSubject);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeacherClassSubject $teacherClassSubject)
    {
        $teacherClassSubject->delete();
        return response()->json(null, 204);
    }
}
