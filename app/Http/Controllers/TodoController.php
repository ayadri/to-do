<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;

use App\Models\Todo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TodoController extends Controller
{

    public function index() {

        $todos = Todo::all();

        return Inertia::render('TodoList', [
            'todos' => $todos
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'task' => 'required|string',
            'priority' => 'required|string',
            'statut' => 'required|string',
            'delai' => 'required|date',
        ]);

        Todo::create($validated);

        return redirect()->route('todos.index');
    }

    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);

        $validated = $request->validate([
            'task' => 'required|string',
            'priority' => 'required|string',
            'statut' => 'required|string',
            'delai' => 'required|date',
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index');
    }


public function destroy($id)
{
    $todo = Todo::findOrFail($id);
    $todo->delete();

 return back(); }

}