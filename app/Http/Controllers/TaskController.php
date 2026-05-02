<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display task list with optional status filter and search.
     */
    public function index(Request $request)
    {
        $query = Task::query();

        // Filter by status
        $filter = $request->query('filter', 'all');
        if ($filter === 'pending') {
            $query->pending();
        } elseif ($filter === 'done') {
            $query->done();
        }

        // Search by title or description
        $search = $request->query('search', '');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tasks = $query->orderBy('deadline')->paginate(8)->withQueryString();

        // Counts for the filter badges
        $counts = [
            'all'     => Task::count(),
            'pending' => Task::pending()->count(),
            'done'    => Task::done()->count(),
        ];

        return view('tasks.index', compact('tasks', 'filter', 'search', 'counts'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done',
            'deadline'    => 'nullable|date',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Display a single task.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing an existing task.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update an existing task.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,done',
            'deadline'    => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Delete a task.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    /**
     * Toggle a task's status between pending and done.
     * Returns JSON for AJAX requests, redirect for regular form submits.
     */
    public function toggleStatus(Task $task)
    {
        $newStatus = $task->isDone() ? 'pending' : 'done';
        $task->update(['status' => $newStatus]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'status'  => $newStatus,
            ]);
        }

        return back()->with('success', 'Task status updated!');
    }
}
