@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark"><i class="bi bi-people-fill me-2 text-primary"></i>Admin Dashboard</h1>
            <p class="text-muted mb-0">View every user's task, lead, assignment, and workflow status</p>
        </div>

        <a href="/dashboard" class="btn btn-primary">My Dashboard</a>
    </div>

    <form method="GET" action="/admin/dashboard" class="row g-2 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search"></div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="priority" class="form-select">
                <option value="">All priorities</option>
                @foreach($priorities as $priority)
                    <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="team_lead_id" class="form-select">
                <option value="">All leads</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('team_lead_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="client_id" class="form-select">
                <option value="">All clients</option>
                @foreach($users->where('role', 'client') as $user)
                    <option value="{{ $user->id }}" @selected((string) request('client_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="employee_id" class="form-select">
                <option value="">All employees</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('employee_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1"><button class="btn btn-primary w-100">Go</button></div>
    </form>

    <div class="row mb-4">
        <div class="col-md-3 mb-3"><div class="stats-card bg-primary text-white"><h5>Total</h5><h2>{{ $tasks->count() }}</h2></div></div>
        <div class="col-md-3 mb-3"><div class="stats-card bg-success text-white"><h5>Completed</h5><h2>{{ $tasks->where('status','Completed')->count() }}</h2></div></div>
        <div class="col-md-3 mb-3"><div class="stats-card bg-warning text-dark"><h5>Pending</h5><h2>{{ $tasks->where('status','Pending')->count() }}</h2></div></div>
        <div class="col-md-3 mb-3"><div class="stats-card bg-danger text-white"><h5>Overdue</h5><h2>{{ $tasks->filter->isOverdue()->count() }}</h2></div></div>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header table-header text-white p-4">
            <h4 class="mb-0"><i class="bi bi-list-task me-2"></i>All User Tasks</h4>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Creator</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Lead</th>
                            <th>Client</th>
                            <th>Assignees</th>
                            <th>Due</th>
                            <th>Files</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td class="fw-bold">#{{ $task->id }}</td>
                                <td>{{ $task->creator?->name ?? $task->user?->name ?? '-' }}</td>
                                <td>{{ $task->title }}</td>
                                <td><span class="badge bg-info text-dark px-3 py-2 rounded-pill">{{ $task->status }}</span></td>
                                <td>{{ $task->priority }}</td>
                                <td>{{ $task->teamLead?->name ?? '-' }}</td>
                                <td>{{ $task->client?->name ?? '-' }}</td>
                                <td>{{ $task->assignees->pluck('name')->join(', ') ?: '-' }}</td>
                                <td class="{{ $task->isOverdue() ? 'text-danger fw-bold' : '' }}">{{ optional($task->due_date)->format('d M Y') ?? '-' }}</td>
                                <td>{{ $task->attachments->count() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center py-5 text-muted">No Tasks Available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body{ background: #f1f5f9; }
    .stats-card{ padding: 22px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
    .stats-card h2{ font-size: 2rem; margin-top: 10px; font-weight: bold; }
    .table-header{ background: linear-gradient(135deg,#0f172a,#1e293b); }
    .table th,.table td{ padding: 16px; vertical-align: middle; }
</style>

@endsection
