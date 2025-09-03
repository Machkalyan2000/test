<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $tasks = $this->taskService->getAllTasks();

        return TaskResource::collection($tasks);
    }

    public function store(CreateTaskRequest $request): TaskResource
    {
        $task = $this->taskService->createTask($request->validated());

        return new TaskResource($task);
    }

    public function show(int $id): TaskResource|JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found'
            ], 404);
        }

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, int $id): TaskResource|JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found'
            ], 404);
        }

        $updatedTask = $this->taskService->updateTask($task, $request->validated());

        return new TaskResource($updatedTask);
    }

    public function destroy(int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found'
            ], 404);
        }

        $this->taskService->deleteTask($task);

        return response()->json([
            'message' => 'Task deleted successfully'
        ], 200);
    }
}
