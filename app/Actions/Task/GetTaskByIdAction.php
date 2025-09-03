<?php

namespace App\Actions\Task;

use App\Models\Task;
use App\UseCases\Task\GetTaskByIdUseCase;

class GetTaskByIdAction
{
    public function __construct(
        private GetTaskByIdUseCase $getTaskByIdUseCase
    ) {}

    public function execute(int $id): ?Task
    {
        return $this->getTaskByIdUseCase->execute($id);
    }
}
