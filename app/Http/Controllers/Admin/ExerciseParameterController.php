<?php

namespace App\Http\Controllers\Admin;

use App\Models\ExerciseParameter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExerciseParameterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parameters = ExerciseParameter::with('topic')->get();
        return view('admin.exercise_parameters.index', compact('parameters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $topics = \App\Models\Topic::all();
        return view('admin.exercise_parameters.create', compact('topics'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:range,dropdown,text',
            'options' => 'nullable|json',
            'default_value' => 'nullable|string',
            'topic_id' => 'required|exists:topics,id',
        ]);

        ExerciseParameter::create($request->all());

        return redirect()->route('admin.exercise-parameters.index')->with('success', 'Exercise parameter created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExerciseParameter $exerciseParameter)
    {
        $topics = \App\Models\Topic::all();
        return view('admin.exercise_parameters.edit', compact('exerciseParameter', 'topics'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExerciseParameter $exerciseParameter)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:range,dropdown,text',
            'options' => 'nullable|json',
            'default_value' => 'nullable|string',
            'topic_id' => 'required|exists:topics,id',
        ]);

        $exerciseParameter->update($request->all());

        return redirect()->route('admin.exercise-parameters.index')->with('success', 'Exercise parameter updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExerciseParameter $exerciseParameter)
    {
        $exerciseParameter->delete();

        return redirect()->route('admin.exercise-parameters.index')->with('success', 'Exercise parameter deleted successfully.');
    }
}
