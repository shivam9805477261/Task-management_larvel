<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class TaskWorkflowService
{
    private const TRANSITIONS = [
        'Pending' => ['Approved'],
        'Approved' => ['In Progress'],
        'In Progress' => ['QA Review'],
        'QA Review' => ['Completed', 'In Progress'],
        'Completed' => [],
    ];

    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function changeStatus(Task $task, string $status, User $user): void
    {
        if ($task->status === $status) {
            return;
        }

        if (! in_array($status, self::TRANSITIONS[$task->status] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => "Cannot move task from {$task->status} to {$status}.",
            ]);
        }

        $oldStatus = $task->status;

        $task->update([
            'status' => $status,
            'completed_at' => $status === 'Completed' ? now() : null,
        ]);

        $this->activityLogger->log($task, $user, 'status_changed', "Status changed from {$oldStatus} to {$status}.", [
            'from' => $oldStatus,
            'to' => $status,
        ]);
    }
}
