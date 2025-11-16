<?php

namespace App\Modules\Tasks\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tasks\Services\TaskService;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Http\Requests\StoreTaskRequest;
use App\Modules\Tasks\Http\Requests\UpdateTaskRequest;
use App\Modules\Tasks\Http\Requests\ShowTaskRequest;
use App\Modules\Tasks\Http\Requests\DeleteTaskRequest;
use App\Helpers\ApiResponse;
use App\Modules\Tasks\Resources\TaskResource;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    public function __construct(protected TaskService $service) {}

    public function index()
    {
        $tasks = $this->service->listUserTasks(auth()->id());
        return ApiResponse::success(
            TaskResource::collection($tasks),
            'Tasks retrieved successfully'
        );
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        $task = $this->service->createTask($data);
        return ApiResponse::success(
            new TaskResource($task),
            'Task created successfully',
            201
        );
    }

    public function show(ShowTaskRequest $request, Task $task)
    {
        $task->load('user');
        return ApiResponse::success(
            new TaskResource($task),
            'Task retrieved successfully'
        );
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $updated = $this->service->updateTask($task, $request->validated());
        return ApiResponse::success(
            new TaskResource($updated),
            'Task updated successfully'
        );
    }

    public function destroy(DeleteTaskRequest $request, Task $task)
    {
        $this->service->deleteTask($task);
        return ApiResponse::success(null, 'Task deleted successfully');
    }
}