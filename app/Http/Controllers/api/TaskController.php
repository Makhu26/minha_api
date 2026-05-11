<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = $request->user()->tasks();
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        return response()->json($query->latest()->get());

    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'status'      => 'required|string',
        ]);

        $task = $request->user()->tasks()->create($validated);
        return response()->json($task, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não encontrado.'], 404);
        }
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não encontrado.'], 404);
        }
        $task->update(['status' => $request->status]);
        return response()->json($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task)
    {
        //
        if ($task->user_id !== $request->user()->id) {
        return response()->json(['message' => 'Não encontrado.'], 404);
        }
        $task->delete();
        return response()->json(['message' => 'Tarefa eliminada com sucesso.']);
    }

}
