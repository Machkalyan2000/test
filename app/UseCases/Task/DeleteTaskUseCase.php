<?php

namespace App\UseCases\Task;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class DeleteTaskUseCase
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function execute(Task $task): bool
    {
        return $this->taskRepository->delete($task);
    }
}
