<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskActivityLog;
use App\Models\User;

class ActivityLogger
{
    public function log(Task $task, ?User $user, string $event, ?string $description = null, array $properties = []): void
    {
        TaskActivityLog::create([
            'task_id' => $task->id,
            'user_id' => $user?->id,
            'event' => $event,
            'description' => $description,
            'properties' => $properties ?: null,
        ]);
    }
}
