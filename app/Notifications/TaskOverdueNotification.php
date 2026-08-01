<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskOverdueNotification extends Notification
{
    use Queueable;

    public function __construct(public Task $task)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Task overdue: '.$this->task->title)
            ->line('A task has become overdue and requires your attention.')
            ->line('Project: '.$this->task->project->name)
            ->line('Task: '.$this->task->title)
            ->line('Due date: '.$this->task->due_date?->toDateTimeString())
            ->action('View Task', url('/'))
            ->line('Please update the task status or reschedule its due date.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'project_id' => $this->task->project_id,
            'due_date' => $this->task->due_date?->toDateTimeString(),
            'status' => $this->task->status,
        ];
    }
}
