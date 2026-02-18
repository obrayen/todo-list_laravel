<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
// use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::latest()->paginate(10);
        return view('todos.index', compact('todos'));
    }
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }
    public function update(Request $request, Todo $todo)
    {
        $todo->update($request->all());
        return redirect()->route('todos.index')->with('success', 'Data berhasil diupdate');
    }
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $todos = Todo::where('title', 'like', "%$keyword%")
            ->orWhere('description', 'like', "%$keyword%")
            ->paginate(10);

        return view('todos.index', compact('todos'));
    }
    public function store(Request $request)
    {
        Todo::create($request->all());
        return redirect()->route('todos.index')->with('success', 'Data ditambahkan');
    }
    // public function update(Request $request, Todo $todo)
    // {
    //     $todo->update($request->all());
    //     return redirect()->route('todos.index')->with('success', 'Data diupdate');
    // }
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'Data dihapus');
    }
}
