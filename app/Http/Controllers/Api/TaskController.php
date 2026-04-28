<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $tasks = $request->user()
            ->tasks()
            ->latest()
            ->paginate(10);

        return $this->successResponse(
            message: 'Tasks fetched successfully.',
            data: [
                'tasks' => TaskResource::collection($tasks->items()),
                'pagination' => [
                    'current_page' => $tasks->currentPage(),
                    'last_page' => $tasks->lastPage(),
                    'per_page' => $tasks->perPage(),
                    'total' => $tasks->total(),
                ],
            ]
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task = $request->user()->tasks()->create($validated);

        return $this->successResponse(
            message: 'Task created successfully.',
            data: new TaskResource($task),
            status: 201
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $task = $this->findUserTask($request, $id);

        if (! $task) {
            return $this->errorResponse('Task not found.', ['task' => ['Task not found.']], 404);
        }

        return $this->successResponse(
            message: 'Task fetched successfully.',
            data: new TaskResource($task)
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $task = $this->findUserTask($request, $id);

        if (! $task) {
            return $this->errorResponse('Task not found.', ['task' => ['Task not found.']], 404);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', 'required', 'in:pending,in_progress,completed'],
        ]);

        $task->update($validated);

        return $this->successResponse(
            message: 'Task updated successfully.',
            data: new TaskResource($task->fresh())
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $task = $this->findUserTask($request, $id);

        if (! $task) {
            return $this->errorResponse('Task not found.', ['task' => ['Task not found.']], 404);
        }

        $task->delete();

        return $this->successResponse(
            message: 'Task deleted successfully.',
            data: []
        );
    }

    private function findUserTask(Request $request, int $taskId): ?Task
    {
        return $request->user()->tasks()->whereKey($taskId)->first();
    }
}
