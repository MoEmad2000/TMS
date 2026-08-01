<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(protected TaskService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['project_id', 'status', 'priority', 'search']);

        $tasks = $this->service->list($filters, (int) $request->query('per_page', 15));

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request, Project $project): TaskResource
    {
        if ($project->user_id !== $request->user()->id) {
            abort(403, 'Forbidden');
        }

        $task = $this->service->create($project, $request->validated());

        return new TaskResource($task);
    }

    public function show(Task $task): TaskResource
    {
        $this->authorizeResource($task);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $this->authorizeResource($task);

        $task = $this->service->update($task, $request->validated());

        return new TaskResource($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorizeResource($task);

        $this->service->delete($task);

        return response()->json([], 204);
    }

    protected function authorizeResource(Task $task): void
    {
        if ($task->project->user_id !== auth()->id()) {
            abort(403, 'Forbidden');
        }
    }
}
