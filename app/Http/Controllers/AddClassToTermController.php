<?php

namespace App\Http\Controllers;

use App\Models\AddClassToTerm;
use Illuminate\Http\Request;

class AddClassToTermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assignments = AddClassToTerm::all();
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
            'school_class_id' => 'required|exists:school_classes,id',
            'term_id' => 'required|exists:terms,id',
        ]);

        $assignment = AddClassToTerm::create($validated);
        return response()->json($assignment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(AddClassToTerm $addClassToTerm)
    {
        return response()->json($addClassToTerm);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AddClassToTerm $addClassToTerm)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AddClassToTerm $addClassToTerm)
    {
        $validated = $request->validate([
            'school_class_id' => 'sometimes|exists:school_classes,id',
            'term_id' => 'sometimes|exists:terms,id',
        ]);

        $addClassToTerm->update($validated);
        return response()->json($addClassToTerm);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AddClassToTerm $addClassToTerm)
    {
        $addClassToTerm->delete();
        return response()->json(null, 204);
    }
}
