<?php

namespace App\Services;

use App\Actions\Task\CreateTaskAction;
use App\Actions\Task\DeleteTaskAction;
use App\Actions\Task\GetAllTasksAction;
use App\Actions\Task\GetTaskByIdAction;
use App\Actions\Task\UpdateTaskAction;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function __construct(
        private CreateTaskAction $createTaskAction,
        private GetAllTasksAction $getAllTasksAction,
        private GetTaskByIdAction $getTaskByIdAction,
        private UpdateTaskAction $updateTaskAction,
        private DeleteTaskAction $deleteTaskAction
    ) {}

    public function getAllTasks(): Collection
    {
        return $this->getAllTasksAction->execute();
    }

    public function getTaskById(int $id): ?Task
    {
        return $this->getTaskByIdAction->execute($id);
    }

    public function createTask(array $data): Task
    {
        return $this->createTaskAction->execute($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        return $this->updateTaskAction->execute($task, $data);
    }

    public function deleteTask(Task $task): bool
    {
        return $this->deleteTaskAction->execute($task);
    }
}
