<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use App\Models\User;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Todo::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datuak = $request->validate([
            'title'         =>  'required|string|max:255',
            'description'   =>  'nullable|string',
            'state'         =>  'required|in:pending,doing,done',
            'priority'      =>  'required|integer|min:0|max:2',
        ]);

        $datuak['user_id'] = User::first()->id;
        $todo = Todo::create($datuak);
        return response()->json($todo, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Todo::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update($request->only(['title','description','state','priority']));
        return response()->json($todo);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Todo::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
