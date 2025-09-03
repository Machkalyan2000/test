<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    public function findAll(): Collection
    {
        return Task::orderBy('created_at', 'desc')->get();
    }
    
    public function findById(int $id): ?Task
    {
        return Task::find($id);
    }
    
    public function create(array $data): Task
    {
        return Task::create($data);
    }
    
    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }
    
    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
