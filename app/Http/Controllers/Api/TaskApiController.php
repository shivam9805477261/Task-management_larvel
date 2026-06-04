<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Services\TaskFileService;
use Illuminate\Http\Request;

class TaskApiController extends ApiController
{
    public function __construct(
        private TaskRepository $tasks,
        private TaskFileService $fileService,
    ) {
    }

    public function index(Request $request)
    {
        return $this->success([
            'data' => $this->tasks->visibleFor($request->user(), $request),
        ], 'Tasks fetched successfully');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load([
            'creator',
            'teamLead',
            'client',
            'assignees',
            'attachments',
            'activityLogs'
        ]);

        return $this->success([
            'data' => $task,
        ], 'Task fetched successfully');
    }

    public function store(StoreTaskRequest $request)
    {
        abort_unless($request->user()->hasTaskPermission('edit'), 403);

        $validated = $request->validated();

        $assigneeIds = $validated['assignee_ids'] ?? [];

        unset($validated['assignee_ids'], $validated['attachments']);

        $task = Task::create($validated + [
            'user_id' => $request->user()->id,
            'creator_id' => $request->user()->id,
            'completed_at' => ($validated['status'] ?? null) === 'Completed' ? now() : null,
        ]);

        $task->assignees()->sync($assigneeIds);

        if ($request->hasFile('attachments')) {
            $this->fileService->storeMany(
                $task,
                $request->file('attachments'),
                $request->user()
            );
        }

        $task->load([
            'creator',
            'teamLead',
            'client',
            'assignees',
            'attachments'
        ]);

        return $this->success([
            'data' => $task,
            'redirect_url' => url('/dashboard')
        ], 'Task created successfully', 201);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validated();

        $assigneeIds = $validated['assignee_ids'] ?? [];

        unset($validated['assignee_ids'], $validated['attachments']);

        $task->update($validated);

        $task->assignees()->sync($assigneeIds);

        if ($request->hasFile('attachments')) {
            $this->fileService->storeMany(
                $task,
                $request->file('attachments'),
                $request->user()
            );
        }

        $task->load([
            'creator',
            'teamLead',
            'client',
            'assignees',
            'attachments'
        ]);

        return $this->success([
            'data' => $task,
            'redirect_url' => url('/dashboard')
        ], 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return $this->success([
            'redirect_url' => url('/dashboard')
        ], 'Task deleted successfully');
    }
}
