<?php

namespace App\UseCases\Task;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class UpdateTaskUseCase
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function execute(Task $task, array $data): Task
    {
        $updateData = [];
        
        if (isset($data['title'])) {
            $updateData['title'] = $data['title'];
        }
        
        if (isset($data['description'])) {
            $updateData['description'] = $data['description'];
        }
        
        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
        }

        return $this->taskRepository->update($task, $updateData);
    }
}
