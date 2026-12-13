<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('category')->where('user_id', $request->user()->id);
        if ($request->filled('q')) $query->where('title', 'like', '%' . $request->q . '%');
        if (in_array($request->status, ['pending', 'completed'], true)) $query->where('status', $request->status);
        if ($request->filled('category')) $query->where('category_id', $request->category);
        $tasks = $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')->orderBy('due_date')->latest()->get();
        $all = Task::where('user_id', $request->user()->id);
        $stats = ['total' => (clone $all)->count(), 'pending' => (clone $all)->where('status', 'pending')->count(), 'completed' => (clone $all)->where('status', 'completed')->count()];
        $categories = Category::orderBy('name')->get();
        return view('tasks.index', compact('tasks', 'stats', 'categories'));
    }

    public function create() { $categories = Category::orderBy('name')->get(); return view('tasks.create', compact('categories')); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        Task::create($data);
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);
        $categories = Category::orderBy('name')->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);
        $task->update($this->validated($request));
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggle(Request $request, Task $task)
    {
        $this->authorizeTask($request, $task);
        $task->update(['status' => $task->status === 'completed' ? 'pending' : 'completed']);
        return back()->with('success', 'Status tugas diperbarui.');
    }

    private function authorizeTask(Request $request, Task $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:pending,completed'],
        ]);
    }
}
