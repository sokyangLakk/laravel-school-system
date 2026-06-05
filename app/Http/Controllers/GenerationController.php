<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use Illuminate\Http\Request;

class GenerationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generations = Generation::all();
        return response()->json($generations);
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
            'name' => 'required|string|unique:generations',
            'year' => 'required|integer|unique:generations',
        ]);

        $generation = Generation::create($validated);
        return response()->json($generation, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Generation $generation)
    {
        return response()->json($generation);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Generation $generation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Generation $generation)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|unique:generations,name,' . $generation->id,
            'year' => 'sometimes|integer|unique:generations,year,' . $generation->id,
        ]);

        $generation->update($validated);
        return response()->json($generation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Generation $generation)
    {
        $generation->delete();
        return response()->json(null, 204);
    }
}
