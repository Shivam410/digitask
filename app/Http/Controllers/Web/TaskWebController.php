<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskWebController extends Controller
{
    private const STATUSES = ['pending', 'in_progress', 'completed'];

    public function index(Request $request): View
    {
        $tasks = $request->user()->tasks()->latest()->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        $statuses = self::STATUSES;

        return view('tasks.create', compact('statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
        ]);

        $request->user()->tasks()->create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Request $request, int $id): View|RedirectResponse
    {
        $task = $this->findOwnedTask($request, $id);

        if (! $task) {
            return redirect()->route('tasks.index')->with('error', 'Task not found.');
        }

        $statuses = self::STATUSES;

        return view('tasks.edit', compact('task', 'statuses'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $task = $this->findOwnedTask($request, $id);

        if (! $task) {
            return redirect()->route('tasks.index')->with('error', 'Task not found.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $task = $this->findOwnedTask($request, $id);

        if (! $task) {
            return redirect()->route('tasks.index')->with('error', 'Task not found.');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    private function findOwnedTask(Request $request, int $id): ?Task
    {
        return $request->user()->tasks()->whereKey($id)->first();
    }
}
