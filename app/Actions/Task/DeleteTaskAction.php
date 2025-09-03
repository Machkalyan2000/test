<?php

namespace App\Actions\Task;

use App\Models\Task;
use App\UseCases\Task\DeleteTaskUseCase;

class DeleteTaskAction
{
    public function __construct(
        private DeleteTaskUseCase $deleteTaskUseCase
    ) {}

    public function execute(Task $task): bool
    {
        return $this->deleteTaskUseCase->execute($task);
    }
}
