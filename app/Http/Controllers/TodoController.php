<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filter = request('filter', 'all');
        $search = request('search');

        $query = Todo::query();

        // Search filter
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        // Sidebar Navigation filters
        switch ($filter) {
            case 'today':
                $query->whereDate('due_date', Carbon::today());
                break;
            case 'upcoming':
                $query->whereDate('due_date', '>', Carbon::today());
                break;
            case 'completed':
                $query->where('status', 'completed');
                break;
            case 'pending':
                $query->where('status', 'pending');
                break;
            case 'all':
            default:
                // No extra filter
                break;
        }

        $todos = $query
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByRaw("CASE WHEN priority = 'high' THEN 0 WHEN priority = 'medium' THEN 1 ELSE 2 END")
            ->orderBy('due_date', 'asc')
            ->get();

        // Productivity Statistics Calculations
        $totalCount = Todo::count();
        $completedCount = Todo::where('status', 'completed')->count();
        $pendingCount = Todo::where('status', 'pending')->count();
        
        $completionRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;

        // Calculate consecutive daily completion streak
        $completedDates = Todo::where('status', 'completed')
            ->orderBy('modified_date', 'desc')
            ->pluck('modified_date')
            ->map(fn($date) => $date->format('Y-m-d'))
            ->unique()
            ->values();

        $streak = 0;
        if ($completedDates->isNotEmpty()) {
            $current = Carbon::today();
            $latest = Carbon::parse($completedDates->first());
            
            // Streak is valid if last completion was today or yesterday
            if ($latest->isToday() || $latest->isYesterday()) {
                foreach ($completedDates as $dateStr) {
                    $date = Carbon::parse($dateStr);
                    if ($current->isSameDay($date)) {
                        $streak++;
                        $current->subDay();
                    } elseif ($current->copy()->subDay()->isSameDay($date)) {
                        $streak++;
                        $current->subDay(2);
                    } else {
                        break;
                    }
                }
            }
        }

        // "Focus of the Day" task (highest priority pending task with earliest due date)
        $focusTask = Todo::where('status', 'pending')
            ->orderByRaw("CASE WHEN priority = 'high' THEN 0 WHEN priority = 'medium' THEN 1 ELSE 2 END")
            ->orderBy('due_date', 'asc')
            ->first();

        // Recent Tasks Timeline (latest modified tasks)
        $recentTasks = Todo::orderBy('modified_date', 'desc')
            ->take(5)
            ->get();

        // Weekly progress chart metrics (last 7 days completed vs created counts)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData['labels'][] = $date->format('D');
            $chartData['completed'][] = Todo::where('status', 'completed')
                ->whereDate('modified_date', $date)
                ->count();
            $chartData['created'][] = Todo::whereDate('created_date', $date)
                ->count();
        }

        return view('todos.index', compact(
            'todos', 
            'filter', 
            'search', 
            'completedCount', 
            'pendingCount', 
            'streak', 
            'completionRate', 
            'focusTask', 
            'recentTasks',
            'chartData'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('todos.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|string|in:normal,medium,high',
            'status' => 'required|string|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        Todo::create($validated);

        return redirect()->route('todos.index')->with('success', 'Todo created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return redirect()->route('todos.index');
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
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|string|in:normal,medium,high',
            'status' => 'required|string|in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', 'Todo updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully!');
    }
}

