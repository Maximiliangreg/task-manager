<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskViewController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        
        $tasksQuery = Task::with('items')->orderBy('created_at', 'desc');

        if (in_array($filter, ['pending', 'inProgress', 'done'])) {
            $tasksQuery->where('status', $filter);
        }

        $tasks = $tasksQuery->get();

        $counts = [
            'all' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'inProgress' => Task::where('status', 'inProgress')->count(),
            'done' => Task::where('status', 'done')->count(),
        ];

        return view('tasks.index', compact('tasks', 'filter', 'counts'));
    }
}
