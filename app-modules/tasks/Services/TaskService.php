<?php

namespace App\Modules\Tasks\Services;

use App\Modules\Tasks\Repositories\TaskRepository;
use App\Modules\Tasks\Models\Task;

class TaskService
{
    public function __construct(protected TaskRepository $repo) {}

    public function listUserTasks($userId)
    {
        return $this->repo->getAllByUser($userId)->load('user');
    }

    public function createTask(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateTask(Task $task, array $data)
    {
        return $this->repo->update($task, $data);
    }

    public function deleteTask(Task $task)
    {
        return $this->repo->delete($task);
    }

    public function findTask($id)
    {
        return $this->repo->find($id);
    }
}