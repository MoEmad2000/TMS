<?php

namespace App\Services;

use App\Jobs\SendTaskOverdueNotificationJob;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TaskService
{
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Task::query()->with('project')->latest();

        if (! empty($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['search'])) {
            $query->where('title', 'like', '%'.Str::of($filters['search'])->trim().'%');
        }

        return $query->paginate($perPage);
    }

    public function create(Project $project, array $data): Task
    {
        $task = $project->tasks()->create($data);

        $this->dispatchOverdueNotification($task);

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        $task = $task->refresh();

        $this->dispatchOverdueNotification($task);

        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    private function dispatchOverdueNotification(Task $task): void
    {
        if ($task->status !== 'done' && $task->due_date !== null && $task->due_date->isPast()) {
            SendTaskOverdueNotificationJob::dispatch($task);
        }
    }

    public function overdueTasks(): \Illuminate\Database\Eloquent\Collection
    {
        return Task::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->get();
    }
}
