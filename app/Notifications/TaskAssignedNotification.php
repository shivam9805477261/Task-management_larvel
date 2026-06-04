<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(private Task $task)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New task assigned: {$this->task->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("A new task has been assigned to you.")
            ->line("Task: {$this->task->title}")
            ->line("Priority: {$this->task->priority}")
            ->line("Status: {$this->task->status}")
            ->line('Due Date: '.($this->task->due_date?->format('d M Y') ?? 'No due date'))
            ->action('View Task', url('/dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'priority' => $this->task->priority,
            'status' => $this->task->status,
        ];
    }
}
