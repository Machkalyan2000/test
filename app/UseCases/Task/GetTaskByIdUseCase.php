<?php

namespace App\UseCases\Task;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class GetTaskByIdUseCase
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function execute(int $id): ?Task
    {
        return $this->taskRepository->findById($id);
    }
}
