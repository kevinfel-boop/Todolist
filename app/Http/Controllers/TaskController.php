<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create'); // Si vous avez un formulaire séparé
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'state' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        Task::create($request->all());

        return redirect()->route('index')->with('success', 'Tâche créée avec succès');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'state' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $task = Task::findOrFail($id);
        $task->update($request->all());

        return redirect()->route('index')->with('success', 'Tâche modifiée avec succès');
    }
}
