<?php

namespace App\Actions\Task;

use App\Models\Task;
use App\UseCases\Task\UpdateTaskUseCase;

class UpdateTaskAction
{
    public function __construct(
        private UpdateTaskUseCase $updateTaskUseCase
    ) {}

    public function execute(Task $task, array $data): Task
    {
        return $this->updateTaskUseCase->execute($task, $data);
    }
}
