<?php

namespace App\UseCases\Task;

use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetAllTasksUseCase
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function execute(): Collection
    {
        return $this->taskRepository->findAll();
    }
}
