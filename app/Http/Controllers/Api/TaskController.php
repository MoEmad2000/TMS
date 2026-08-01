<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Services\ApiResponseService;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(protected TaskService $service, protected ApiResponseService $responseService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['project_id', 'status', 'priority', 'search']);

        $tasks = $this->service->list($filters, (int) $request->query('per_page', 15));

        return $this->responseService->success(TaskResource::collection($tasks));
    }

    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        if ($project->user_id !== $request->user()->id) {
            return $this->responseService->fail('Forbidden', 403);
        }

        $task = $this->service->create($project, $request->validated());

        return $this->responseService->success(new TaskResource($task), 201);
    }

    public function show(Task $task): JsonResponse
    {
        if (! $this->authorizeResource($task)) {
            return $this->responseService->fail('Forbidden', 403);
        }

        return $this->responseService->success(new TaskResource($task));
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        if (! $this->authorizeResource($task)) {
            return $this->responseService->fail('Forbidden', 403);
        }

        $task = $this->service->update($task, $request->validated());

        return $this->responseService->success(new TaskResource($task));
    }

    public function destroy(Task $task): JsonResponse
    {
        if (! $this->authorizeResource($task)) {
            return $this->responseService->fail('Forbidden', 403);
        }

        $this->service->delete($task);

        return $this->responseService->success([], 204);
    }

    protected function authorizeResource(Task $task): bool
    {
        if ($task->project->user_id !== auth()->id()) {
            return false;
        }

        return true;
    }
}
