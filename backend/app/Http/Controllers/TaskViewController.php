<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskViewController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        
        $query = Task::with('items');
        
        if ($filter !== 'all') {
            $query->where('status', $filter);
        }
        
        $tasks = $query->latest()->get();
        
        $counts = [
            'all' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'inProgress' => Task::where('status', 'inProgress')->count(),
            'done' => Task::where('status', 'done')->count(),
        ];
        
        return view('tasks.index', compact('tasks', 'filter', 'counts'));
    }
}
