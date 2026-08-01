<?php

namespace App\Console\Commands;

use App\Jobs\SendTaskOverdueNotificationJob;
use App\Services\TaskService;
use Illuminate\Console\Command;

class NotifyOverdueTasks extends Command
{
    protected $signature = 'tasks:notify-overdue';
    protected $description = 'Scan overdue tasks and dispatch overdue notification jobs.';

    public function __construct(protected TaskService $taskService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $tasks = $this->taskService->overdueTasks();

        foreach ($tasks as $task) {
            SendTaskOverdueNotificationJob::dispatch($task);
        }

        $this->info('Dispatched notifications for '.$tasks->count().' overdue tasks.');

        return 0;
    }
}
