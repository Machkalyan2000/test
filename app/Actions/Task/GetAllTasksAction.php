<?php

namespace App\Actions\Task;

use App\UseCases\Task\GetAllTasksUseCase;
use Illuminate\Database\Eloquent\Collection;

class GetAllTasksAction
{
    public function __construct(
        private GetAllTasksUseCase $getAllTasksUseCase
    ) {}

    public function execute(): Collection
    {
        return $this->getAllTasksUseCase->execute();
    }
}
