<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\TaskAttachment;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use App\Repositories\TaskRepository;
use App\Services\ActivityLogger;
use App\Services\TaskFileService;
use App\Services\TaskWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function __construct(
        private TaskRepository $tasks,
        private ActivityLogger $activityLogger,
        private TaskFileService $fileService,
        private TaskWorkflowService $workflowService,
    ) {
    }

    public function index(Request $request)
    {
        $tasks = $this->tasks->visibleFor($request->user(), $request);
        $users = User::orderBy('id', 'asc')->get();
        $statuses = Task::STATUSES;
        $priorities = Task::PRIORITIES;
        return view('tasks.index', compact('tasks', 'users', 'statuses', 'priorities'));
    }

    public function adminDashboard(Request $request)
    {
        $tasks = $this->tasks->allFiltered($request);
        $users = User::orderBy('id', 'asc')->get();
        $statuses = Task::STATUSES;
        $priorities = Task::PRIORITIES;

        return view('tasks.admin', compact('tasks', 'users', 'statuses', 'priorities'));
    }

    public function create()
    {
        abort_unless(request()->user()->hasTaskPermission('edit'), 403);

        $users = User::orderBy('id', 'asc')->get();
        $clients = User::where('role', 'client')->orderBy('id', 'asc')->get();
        $statuses = Task::STATUSES;
        $priorities = Task::PRIORITIES;

        return view('tasks.create', compact('users', 'clients', 'statuses', 'priorities'));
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
        $this->notifyTaskPeople($task, $assigneeIds);

        if ($request->hasFile('attachments')) {
            $this->fileService->storeMany($task, $request->file('attachments'), $request->user());
        }

        $this->activityLogger->log($task, $request->user(), 'created', 'Task created.');

        return redirect('/dashboard')->with('success', 'Task Added');
    }

    public function edit(Task $task)
    {
        $task->load(['assignees', 'attachments', 'activityLogs.user']);
        $this->authorize('view', $task);
        $canUpdate = request()->user()->can('update', $task);

        $users = User::orderBy('id', 'asc')->get();
        $clients = User::where('role', 'client')->orderBy('id', 'asc')->get();
        $statuses = Task::STATUSES;
        $priorities = Task::PRIORITIES;

        return view('tasks.edit', compact('task', 'users', 'clients', 'statuses', 'priorities', 'canUpdate'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->load('assignees');
        $this->authorize('update', $task);

        $validated = $request->validated();
        $assigneeIds = $validated['assignee_ids'] ?? [];
        $newStatus = $validated['status'];
        unset($validated['assignee_ids'], $validated['attachments'], $validated['status']);

        $task->update($validated);
        $previousAssigneeIds = $task->assignees->pluck('id')->all();
        $task->assignees()->sync($assigneeIds);
        $this->notifyTaskPeople($task, array_diff($assigneeIds, $previousAssigneeIds));

        if ($task->status !== $newStatus) {
            $this->authorize('changeStatus', $task);
            $this->workflowService->changeStatus($task, $newStatus, $request->user());
        }

        if ($request->hasFile('attachments')) {
            $this->fileService->storeMany($task, $request->file('attachments'), $request->user());
        }

        $this->activityLogger->log($task, $request->user(), 'updated', 'Task details updated.');

        return redirect('/dashboard')->with('success', 'Task Updated');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $this->activityLogger->log($task, request()->user(), 'deleted', 'Task deleted.');
        $task->delete();

        return redirect('/dashboard')->with('success', 'Task Deleted');
    }

    public function report(Request $request)
    {
        $report = $this->tasks->reportData($request->user());

        return view('tasks.report', compact('report'));
    }

    public function downloadAttachment(TaskAttachment $attachment)
    {
        $this->authorize('view', $attachment->task);

        return Storage::disk('public')->download($attachment->path, $attachment->original_name);
    }

    private function notifyTaskPeople(Task $task, array $assigneeIds): void
    {
        $recipientIds = collect($assigneeIds)
            ->push($task->team_lead_id)
            ->filter()
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            return;
        }

        User::whereIn('id', $recipientIds)->get()
            ->each(fn (User $user) => $user->notify(new TaskAssignedNotification($task)));
    }
}
