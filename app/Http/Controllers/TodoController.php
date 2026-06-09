<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::orderBy('created_date', 'desc')->get();

        $totalTodos = $todos->count();
        $completedTodos = $todos->where('status', 'completed')->count();
        $pendingTodos = $todos->where('status', 'pending')->count();
        $productivityScore = $totalTodos > 0 ? round(($completedTodos / $totalTodos) * 100) : 0;

        // Calculate daily completion streak
        $streak = 0;
        $date = now()->startOfDay();
        $checkedToday = false;

        while (true) {
            $hasCompletedOnDate = Todo::where('status', 'completed')
                ->whereDate('modified_date', $date->toDateString())
                ->exists();

            if ($hasCompletedOnDate) {
                $streak++;
                $date->subDay();
                $checkedToday = true;
            } else {
                if ($date->isToday() && !$checkedToday) {
                    $date->subDay();
                    continue;
                }
                break;
            }
        }

        // Get unique projects
        $projects = Todo::whereNotNull('project')
            ->where('project', '!=', '')
            ->distinct()
            ->pluck('project')
            ->toArray();

        // Get recent activity timeline (e.g. last 5 modified/created todos)
        $recentActivities = Todo::orderBy('modified_date', 'desc')
            ->take(5)
            ->get()
            ->map(function ($todo) {
                return [
                    'id' => $todo->id,
                    'title' => $todo->title,
                    'status' => $todo->status,
                    'time_diff' => $todo->modified_date->diffForHumans(),
                ];
            });

        return view('dashboard', compact(
            'todos',
            'totalTodos',
            'completedTodos',
            'pendingTodos',
            'productivityScore',
            'streak',
            'projects',
            'recentActivities'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTodoRequest $request)
    {
        $todo = Todo::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Todo created successfully.',
                'todo' => $todo
            ]);
        }

        return redirect()->route('todos.index')->with('success', 'Todo created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'todo' => $todo
            ]);
        }
        return view('todos.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        $todo->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Todo updated successfully.',
                'todo' => $todo
            ]);
        }

        return redirect()->route('todos.index')->with('success', 'Todo updated successfully.');
    }

    /**
     * Toggle the status of the specified resource.
     */
    public function toggle(Todo $todo)
    {
        $todo->status = $todo->status === 'completed' ? 'pending' : 'completed';
        $todo->save();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.',
                'todo' => $todo
            ]);
        }

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Todo deleted successfully.'
            ]);
        }

        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully.');
    }
}
