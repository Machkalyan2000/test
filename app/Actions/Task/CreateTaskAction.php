<?php

namespace App\Actions\Task;

use App\Models\Task;
use App\UseCases\Task\CreateTaskUseCase;

class CreateTaskAction
{
    public function __construct(
        private CreateTaskUseCase $createTaskUseCase
    ) {}

    public function execute(array $data): Task
    {
        return $this->createTaskUseCase->execute($data);
    }
}
