<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $user->hasTaskPermission('view') && $this->manage($user, $task);
    }

    public function update(User $user, Task $task): bool
    {
        return $user->hasTaskPermission('edit') && ! $task->isCompleted() && $this->manage($user, $task);
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->hasTaskPermission('edit') && ! $task->isCompleted() && (
            $user->hasRole('super_admin', 'admin') || $task->creator_id === $user->id || $task->user_id === $user->id
        );
    }

    public function changeStatus(User $user, Task $task): bool
    {
        return $user->hasTaskPermission('edit') && (
            $user->hasRole('super_admin', 'admin', 'team_lead')
            || $task->team_lead_id === $user->id
            || $task->assignees->contains('id', $user->id)
        );
    }

    private function manage(User $user, Task $task): bool
    {
        return $user->hasRole('super_admin', 'admin')
            || $task->creator_id === $user->id
            || $task->user_id === $user->id
            || $task->team_lead_id === $user->id
            || $task->client_id === $user->id
            || $task->assignees->contains('id', $user->id);
    }
}
