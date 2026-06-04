@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card p-4">
                <h2 class="mb-4">{{ $canUpdate ? 'Edit Task' : 'View Task' }}</h2>

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form action="/task/update/{{ $task->id }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="text" name="title" value="{{ old('title', $task->title) }}" class="form-control mb-3" required @disabled(! $canUpdate)>

                    <textarea name="description" class="form-control mb-3" rows="5" required @disabled(! $canUpdate)>{{ old('description', $task->description) }}</textarea>

                    <div class="row">
                        <div class="col-md-4">
                            <select name="status" class="form-control mb-3" @disabled(! $canUpdate)>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select name="priority" class="form-control mb-3" @disabled(! $canUpdate)>
                                @foreach($priorities as $priority)
                                    <option value="{{ $priority }}" @selected(old('priority', $task->priority) === $priority)>{{ $priority }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="form-control mb-3" @disabled(! $canUpdate)>
                        </div>
                    </div>

                    <input type="text" name="category" value="{{ old('category', $task->category) }}" class="form-control mb-3" placeholder="Category" @disabled(! $canUpdate)>

                    <select name="team_lead_id" class="form-control mb-3" @disabled(! $canUpdate)>
                        <option value="">No team lead</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('team_lead_id', $task->team_lead_id) === (string) $user->id)>
                                {{ $user->name }} ({{ $user->role }})
                            </option>
                        @endforeach
                    </select>

                    <select name="client_id" class="form-control mb-3" @disabled(! $canUpdate)>
                        <option value="">No client attached</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected((string) old('client_id', $task->client_id) === (string) $client->id)>
                                {{ $client->name }} ({{ $client->email }})
                            </option>
                        @endforeach
                    </select>

                    <label class="form-label">Assigned Employees</label>
                    <select name="assignee_ids[]" class="form-control mb-3" multiple size="5" @disabled(! $canUpdate)>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(in_array($user->id, old('assignee_ids', $task->assignees->pluck('id')->all())))>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>

                    @if($canUpdate)
                        <label class="form-label">Add Attachments</label>
                        <input type="file" name="attachments[]" class="form-control mb-4" multiple>
                    @endif

                    @if($task->attachments->isNotEmpty())
                        <h5>Attachments</h5>
                        <div class="row mb-4">
                            @foreach($task->attachments as $attachment)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        @if($attachment->isImage())
                                            <img src="{{ asset('storage/'.$attachment->path) }}" class="img-fluid rounded mb-2" alt="{{ $attachment->original_name }}">
                                        @endif
                                        <div class="fw-semibold">{{ $attachment->original_name }}</div>
                                        <div class="text-muted small">Version {{ $attachment->version }}</div>
                                        <a href="/attachments/{{ $attachment->id }}/download" class="btn btn-sm btn-outline-primary mt-2">Download</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($task->activityLogs->isNotEmpty())
                        <h5>Activity History</h5>
                        <ul class="list-group mb-4">
                            @foreach($task->activityLogs->sortByDesc('created_at') as $log)
                                <li class="list-group-item">
                                    <strong>{{ $log->event }}</strong>
                                    <span class="text-muted">by {{ $log->user?->name ?? 'System' }} on {{ $log->created_at->format('d M Y H:i') }}</span>
                                    <div>{{ $log->description }}</div>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if($canUpdate)
                        <button class="btn btn-success w-100">Update Task</button>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
