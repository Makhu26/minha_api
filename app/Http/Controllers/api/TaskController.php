<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;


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

        try {
            $request->user()->tasks()->create($validated);
        } catch (\Exception $e) {
             dd($e->getMessage()); // Isto vai parar o código e mostrar o erro exato da base de dados
        }


        //$request->user()->tasks()->create($validated);
        /*$task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => $validated['status'],
        ]);*/
        //return response()->json($task, 201);
        //return redirect()->route('dashboard')->with('success', 'Cadastro realizado com sucesso!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {

        $task = \App\Models\Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Tarefa não encontrada.'], 404);
        }

        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não autorizado.'], 403);
         }

        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
       /* if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não encontrado.'], 404);
        }
        $task->update(['status' => $request->status]);
        return response()->json($task); */

        $task = \App\Models\Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Tarefa não encontrada.'], 404);
        }

        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não autorizado.'], 403);
        }

        // Valida apenas o que foi enviado (sometimes)
        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'status'      => 'sometimes|string',
        ]);


        try {
            $task = \App\Models\Task::findOrFail($id);
            $task->update($request->all());
        return response()->json($task);
    } catch (\Exception $e) {
        // Isso vai devolver o erro real no Insomnia em vez do 500 genérico
        return response()->json(['error' => $e->getMessage()], 500);
    }

        $task->update($validated);

         return response()->json($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {

        // 1. Tenta encontrar a task pelo ID
        $task = \App\Models\Task::find($id);

        // 2. Se não existir, retorna 404
        if (!$task) {
            return response()->json(['message' => 'Tarefa não encontrada.'], 404);
        }

        // 3. Se não for do utilizador logado, retorna 403 (Proibido)
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não tem permissão para eliminar esta tarefa.'], 403);
        }

        // 4. Elimina e retorna sucesso
        $task->delete();
        return response()->json(['message' => 'Tarefa eliminada com sucesso.']);
    }
}


