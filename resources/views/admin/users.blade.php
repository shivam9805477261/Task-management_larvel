@extends('layouts.app')

@section('content')

<div class="users-page py-3">
    <div class="users-header d-flex justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-gear me-2 text-primary"></i>
                User Management
            </h1>
            <p class="text-muted mb-0">Super admin can review users, roles, and task permissions</p>
        </div>

        <a href="/register" class="btn add-user-btn">
            <i class="bi bi-person-plus-fill me-2"></i>
            Add User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="users-panel">
        <div class="table-header text-white">
            <h4 class="mb-0"><i class="bi bi-people-fill me-2"></i>All Users</h4>
        </div>

        <div class="p-0">
            <div class="table-responsive">
                <table class="table users-table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="id-col">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Task Permission</th>
                            <th>Created</th>
                            <th>Permissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="fw-bold">#{{ $user->id }}</td>
                                <td>
                                    <div class="user-name-cell">{{ $user->name }}</div>
                                    @if(auth()->id() === $user->id)
                                        <span class="current-user-badge">Current user</span>
                                    @endif
                                </td>
                                <td class="email-cell">{{ $user->email }}</td>
                                <td><span class="role-badge">{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</span></td>
                                <td><span class="permission-badge">{{ \App\Models\User::TASK_PERMISSIONS[$user->task_permission ?? 'edit'] ?? ($user->task_permission ?? 'Edit') }}</span></td>
                                <td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    <form action="/admin/users/{{ $user->id }}/role"
                                          method="POST"
                                          class="permission-form">
                                        @csrf
                                        <select name="role"
                                                class="form-select form-select-sm role-select"
                                                @disabled(auth()->id() === $user->id && $user->role === 'super_admin')>
                                            @foreach($roles as $value => $label)
                                                <option value="{{ $value }}" @selected($user->role === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <select name="task_permission"
                                                class="form-select form-select-sm permission-select"
                                                @disabled(auth()->id() === $user->id && $user->role === 'super_admin')>
                                            @foreach($taskPermissions as $value => $label)
                                                <option value="{{ $value }}" @selected(($user->task_permission ?? 'edit') === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm save-btn"
                                                @disabled(auth()->id() === $user->id && $user->role === 'super_admin')>
                                            Save
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    @if(auth()->id() === $user->id)
                                        <span class="locked-action">Protected</span>
                                    @else
                                    <form action="/admin/users/{{ $user->id }}/delete"
                                          method="POST"
                                          onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm delete-btn" title="Delete user">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body{ background: #f3f6fb; }
    .users-page{ max-width: 100%; }
    .users-header h1{ font-size: 2rem; line-height: 1.15; }
    .add-user-btn{
        align-items: center;
        background: #2563eb;
        border: none;
        border-radius: 8px;
        box-shadow: 0 8px 18px rgba(37,99,235,0.18);
        color: white;
        display: inline-flex;
        font-weight: 600;
        justify-content: center;
        min-height: 42px;
        padding: 10px 18px;
        white-space: nowrap;
    }
    .add-user-btn:hover{ background: #1d4ed8; color: white; }
    .alert{ border: none; border-radius: 8px; font-weight: 500; }
    .users-panel{
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 28px rgba(15,23,42,0.08);
        overflow: hidden;
    }
    .table-header{ background: #111827; padding: 18px 20px; }
    .users-table{ table-layout: fixed; }
    .users-table th{
        color: #475569;
        font-size: 0.78rem;
        letter-spacing: 0;
        padding: 14px 16px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .users-table td{ padding: 16px; vertical-align: middle; }
    .users-table .id-col{ width: 72px; }
    .users-table th:nth-child(2){ width: 17%; }
    .users-table th:nth-child(3){ width: 21%; }
    .users-table th:nth-child(4){ width: 12%; }
    .users-table th:nth-child(5){ width: 13%; }
    .users-table th:nth-child(6){ width: 110px; }
    .users-table th:nth-child(7){ width: 350px; }
    .users-table th:nth-child(8){ width: 92px; }
    .user-name-cell{
        color: #111827;
        font-weight: 700;
        line-height: 1.25;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .email-cell{
        color: #475569;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .role-badge,
    .permission-badge,
    .current-user-badge,
    .locked-action{
        border-radius: 999px;
        display: inline-flex;
        font-size: 0.78rem;
        font-weight: 700;
        justify-content: center;
        min-width: 86px;
        padding: 7px 10px;
        white-space: nowrap;
    }
    .role-badge{ background: #e0f2fe; color: #075985; }
    .permission-badge{ background: #eef2ff; color: #3730a3; }
    .current-user-badge{
        background: #ecfdf5;
        color: #047857;
        margin-top: 6px;
        min-width: auto;
        padding: 5px 9px;
    }
    .locked-action{ background: #f1f5f9; color: #64748b; min-width: auto; }
    .permission-form{
        align-items: center;
        display: grid;
        gap: 8px;
        grid-template-columns: minmax(130px, 1fr) minmax(110px, 0.8fr) 64px;
    }
    .role-select,
    .permission-select,
    .save-btn{
        border-radius: 8px;
        height: 34px;
    }
    .save-btn{
        align-items: center;
        display: inline-flex;
        font-weight: 700;
        justify-content: center;
        padding: 0 12px;
    }
    .delete-btn{
        align-items: center;
        border-radius: 8px;
        display: inline-flex;
        height: 34px;
        justify-content: center;
        padding: 0;
        width: 34px;
    }
    @media (max-width: 991.98px){
        .users-header{ flex-direction: column; }
        .add-user-btn{ width: 100%; }
        .users-table{ min-width: 1120px; }
    }
</style>

@endsection
