<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ApiResponseService;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(protected ProjectService $service, protected ApiResponseService $responseService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $projects = $this->service->paginateForUser($request->user(), $request->query('per_page', 15));

        return $this->responseService->success(ProjectResource::collection($projects));
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->service->create($request->user(), $request->validated());

        return $this->responseService->success(new ProjectResource($project), 201);
    }

    public function show(Project $project): JsonResponse
    {
        $this->authorizeResource($project);

        return $this->responseService->success(new ProjectResource($project));
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $this->authorizeResource($project);

        $project = $this->service->update($project, $request->validated());

        return $this->responseService->success(new ProjectResource($project));
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->authorizeResource($project);

        $this->service->delete($project);

        return $this->responseService->success([], 204);
    }

    protected function authorizeResource(Project $project): void
    {
        if ($project->user_id !== auth()->id()) {
            abort(403, 'Forbidden');
        }
    }
}
