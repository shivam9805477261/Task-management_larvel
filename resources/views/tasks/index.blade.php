@extends('layouts.app')

@section('content')

<div class="dashboard-page py-3">
    <div class="dashboard-header d-flex justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h1>
            <p class="text-muted mb-0">Manage assigned work, workflow stages, and files</p>
        </div>

        <div class="dashboard-actions d-flex gap-2">
            <a href="/reports" class="btn reports-action-btn">
                <i class="bi bi-graph-up-arrow me-2"></i>Reports
            </a>
            @if(auth()->user()->hasTaskPermission('edit'))
                <a href="/task/create" class="btn add-task-btn"><i class="bi bi-plus-circle-fill me-2"></i>Add Task</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert custom-alert alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="GET" action="/dashboard" class="filter-bar mb-4">
        <div class="filter-field filter-search">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search tasks">
        </div>
        <div class="filter-field">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <select name="priority" class="form-select">
                <option value="">All priorities</option>
                @foreach($priorities as $priority)
                    <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <select name="employee_id" class="form-select">
                <option value="">All employees</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('employee_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <input type="date" name="due_to" value="{{ request('due_to') }}" class="form-control">
        </div>
        <div class="filter-submit">
            <button class="btn btn-primary w-100">Go</button>
        </div>
    </form>

    <div class="stats-grid mb-4">
        <div class="stats-card total-card text-white">
            <div>
                <span>Total</span>
                <h2>{{ $tasks->count() }}</h2>
            </div>
            <i class="bi bi-collection"></i>
        </div>
        <div class="stats-card completed-card text-white">
            <div>
                <span>Completed</span>
                <h2>{{ $tasks->where('status','Completed')->count() }}</h2>
            </div>
            <i class="bi bi-check2-circle"></i>
        </div>
        <div class="stats-card pending-card text-dark">
            <div>
                <span>Pending</span>
                <h2>{{ $tasks->where('status','Pending')->count() }}</h2>
            </div>
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="stats-card overdue-card text-white">
            <div>
                <span>Overdue</span>
                <h2>{{ $tasks->filter->isOverdue()->count() }}</h2>
            </div>
            <i class="bi bi-exclamation-triangle"></i>
        </div>
    </div>

    <div class="task-panel">
        <div class="table-header text-white">
            <h4 class="mb-0"><i class="bi bi-list-task me-2"></i>Task List</h4>
        </div>

        <div class="p-0">
            <div class="table-responsive">
                <table class="table task-table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="id-col">ID</th>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Lead</th>
                            <th>Client</th>
                            <th>Assignees</th>
                            <th>Due</th>
                            <th class="text-center">Files</th>
                            <th class="text-end action-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td class="fw-bold">#{{ $task->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $task->title }}</div>
                                    <div class="text-muted small">{{ $task->category ?? 'No category' }}</div>
                                </td>
                                <td><span class="status-pill">{{ $task->status }}</span></td>
                                <td><span class="priority-pill">{{ $task->priority }}</span></td>
                                <td>{{ $task->teamLead?->name ?? '-' }}</td>
                                <td>{{ $task->client?->name ?? '-' }}</td>
                                <td class="assignee-cell">{{ $task->assignees->pluck('name')->join(', ') ?: '-' }}</td>
                                <td class="{{ $task->isOverdue() ? 'text-danger fw-bold' : '' }}">{{ optional($task->due_date)->format('d M Y') ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="file-count">{{ $task->attachments->count() }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="action-group">
                                    @can('update', $task)
                                        <a href="/task/edit/{{ $task->id }}" class="btn btn-warning btn-sm action-btn" title="Edit task"><i class="bi bi-pencil-square"></i></a>
                                    @elsecan('view', $task)
                                        <a href="/task/edit/{{ $task->id }}" class="btn btn-primary btn-sm action-btn"><i class="bi bi-eye-fill"></i></a>
                                    @endcan
                                    @can('delete', $task)
                                        <a href="/task/delete/{{ $task->id }}" class="btn btn-danger btn-sm action-btn" title="Delete task"><i class="bi bi-trash-fill"></i></a>
                                    @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>No Tasks Available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body{ background: #f3f6fb; }
    .dashboard-page{ max-width: 100%; }
    .dashboard-header h1{ font-size: 2rem; line-height: 1.15; }
    .dashboard-actions .btn{
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }
    .reports-action-btn{ background: #0f766e; color: white; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 600; box-shadow: 0 8px 18px rgba(15,118,110,0.18); }
    .reports-action-btn:hover{ color: white; background: #115e59; }
    .add-task-btn{ background: #2563eb; color: white; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 600; text-decoration: none; box-shadow: 0 8px 18px rgba(37,99,235,0.18); }
    .add-task-btn:hover{ color: white; background: #1d4ed8; }
    .custom-alert{ border-radius: 8px; border: none; background: #dcfce7; color: #166534; font-weight: 500; }
    .filter-bar{
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(15,23,42,0.06);
        display: grid;
        gap: 12px;
        grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(150px, 1fr)) 82px;
        padding: 14px;
    }
    .filter-bar .form-control,
    .filter-bar .form-select,
    .filter-bar .btn{
        height: 42px;
        border-radius: 8px;
    }
    .stats-grid{
        display: grid;
        gap: 16px;
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
    .stats-card{
        align-items: center;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(15,23,42,0.08);
        display: flex;
        justify-content: space-between;
        min-height: 112px;
        padding: 20px;
    }
    .stats-card span{ display: block; font-size: 0.95rem; font-weight: 700; opacity: 0.9; }
    .stats-card h2{ font-size: 2rem; margin: 8px 0 0; font-weight: bold; line-height: 1; }
    .stats-card i{ font-size: 2rem; opacity: 0.72; }
    .total-card{ background: #2563eb; }
    .completed-card{ background: #059669; }
    .pending-card{ background: #facc15; }
    .overdue-card{ background: #dc2626; }
    .task-panel{
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 28px rgba(15,23,42,0.08);
        overflow: hidden;
    }
    .table-header{ background: #111827; padding: 18px 20px; }
    .task-table{ table-layout: fixed; }
    .task-table th{
        color: #475569;
        font-size: 0.78rem;
        letter-spacing: 0;
        padding: 14px 16px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .task-table td{ padding: 16px; vertical-align: middle; }
    .task-table .id-col{ width: 72px; }
    .task-table .action-col{ width: 118px; }
    .task-table td:nth-child(2){ width: 24%; }
    .assignee-cell{
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .status-pill,
    .priority-pill{
        border-radius: 999px;
        display: inline-flex;
        font-size: 0.78rem;
        font-weight: 700;
        justify-content: center;
        min-width: 86px;
        padding: 7px 10px;
        white-space: nowrap;
    }
    .status-pill{ background: #e0f2fe; color: #075985; }
    .priority-pill{ background: #eef2ff; color: #3730a3; }
    .file-count{
        align-items: center;
        background: #f1f5f9;
        border-radius: 999px;
        display: inline-flex;
        font-weight: 700;
        height: 28px;
        justify-content: center;
        min-width: 34px;
        padding: 0 10px;
    }
    .action-group{
        display: inline-flex;
        gap: 6px;
        justify-content: flex-end;
        min-width: 78px;
    }
    .action-btn{
        align-items: center;
        border-radius: 8px;
        display: inline-flex;
        height: 34px;
        justify-content: center;
        margin: 0;
        padding: 0;
        width: 34px;
    }
    @media (max-width: 1199.98px){
        .filter-bar{ grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .filter-search{ grid-column: span 2; }
    }
    @media (max-width: 767.98px){
        .dashboard-header{ flex-direction: column; }
        .dashboard-actions{ width: 100%; }
        .dashboard-actions .btn{ flex: 1; }
        .filter-bar,
        .stats-grid{ grid-template-columns: 1fr; }
        .filter-search{ grid-column: auto; }
        .task-table{ min-width: 980px; }
    }
</style>

@endsection
