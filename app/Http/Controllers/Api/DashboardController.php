<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Services\ApiResponseService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected ApiResponseService $responseService)
    {
    }

    public function __invoke(Request $request)
    {
        $userId = $request->user()->id;

        $totalProjects = Project::where('user_id', $userId)->count();
        $activeProjects = Project::where('user_id', $userId)->where('status', 'active')->count();

        $totalTasks = Task::whereHas('project', fn($q) => $q->where('user_id', $userId))->count();
        $completedTasks = Task::whereHas('project', fn($q) => $q->where('user_id', $userId))->where('status', 'done')->count();
        $pendingTasks = Task::whereHas('project', fn($q) => $q->where('user_id', $userId))->where('status', '!=', 'done')->count();
        $overdueTasks = Task::whereHas('project', fn($q) => $q->where('user_id', $userId))->whereNotNull('due_date')->where('due_date', '<', now())->where('status', '!=', 'done')->count();

        return $this->responseService->success([
            'total_projects' => $totalProjects,
            'active_projects' => $activeProjects,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'pending_tasks' => $pendingTasks,
            'overdue_tasks' => $overdueTasks,
        ]);
    }
}
