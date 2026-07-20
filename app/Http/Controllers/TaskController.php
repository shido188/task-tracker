<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // 1. Fetch tasks and show the page
    public function index()
    {
        $tasks = Task::all();
        return view('tasks', compact('tasks'));
    }

    // 2. Save a new task to the database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        Task::create([
            'title' => $request->title,
        ]);

        return redirect('/tasks');
    }

    // 3. Remove a completed task
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect('/tasks');
    }
}