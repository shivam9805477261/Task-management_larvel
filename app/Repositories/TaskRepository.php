<?php

namespace App\Repositories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TaskRepository
{
    public function visibleFor(User $user, Request $request): Collection
    {
        return $this->filter($request, $this->visibleQuery($user))
            ->orderBy('id', 'asc')
            ->get();
    }

    public function allFiltered(Request $request): Collection
    {
        return $this->filter($request, Task::query())
            ->orderBy('id', 'asc')
            ->get();
    }

    public function reportData(User $user): array
    {
        $query = $this->visibleQuery($user);

        return [
            'total' => (clone $query)->count(),
            'completed' => (clone $query)->where('status', 'Completed')->count(),
            'overdue' => (clone $query)->whereDate('due_date', '<', now())->where('status', '!=', 'Completed')->count(),
            'by_status' => (clone $query)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'by_priority' => (clone $query)->selectRaw('priority, count(*) as total')->groupBy('priority')->pluck('total', 'priority'),
        ];
    }

    private function visibleQuery(User $user): Builder
    {
        return Task::query()
            ->with(['creator', 'teamLead', 'client', 'assignees', 'attachments'])
            ->when(! $user->hasRole('super_admin', 'admin'), function (Builder $query) use ($user) {
                if ($user->hasRole('client')) {
                    $query->where('client_id', $user->id);

                    return;
                }

                $query->where(function (Builder $query) use ($user) {
                    $query->where('creator_id', $user->id)
                        ->orWhere('team_lead_id', $user->id)
                        ->orWhere('client_id', $user->id)
                        ->orWhereHas('assignees', fn (Builder $assignees) => $assignees->where('users.id', $user->id));
                });
            });
    }

    private function filter(Request $request, Builder $query): Builder
    {
        return $query
            ->with(['creator', 'teamLead', 'client', 'assignees', 'attachments'])
            ->when($request->filled('search'), function (Builder $query) use ($request) {
                $search = $request->string('search');

                $query->where(function (Builder $query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->status))
            ->when($request->filled('priority'), fn (Builder $query) => $query->where('priority', $request->priority))
            ->when($request->filled('category'), fn (Builder $query) => $query->where('category', $request->category))
            ->when($request->filled('team_lead_id'), fn (Builder $query) => $query->where('team_lead_id', $request->team_lead_id))
            ->when($request->filled('client_id'), fn (Builder $query) => $query->where('client_id', $request->client_id))
            ->when($request->filled('employee_id'), function (Builder $query) use ($request) {
                $query->whereHas('assignees', fn (Builder $assignees) => $assignees->where('users.id', $request->employee_id));
            })
            ->when($request->filled('due_from'), fn (Builder $query) => $query->whereDate('due_date', '>=', $request->due_from))
            ->when($request->filled('due_to'), fn (Builder $query) => $query->whereDate('due_date', '<=', $request->due_to));
    }
}
