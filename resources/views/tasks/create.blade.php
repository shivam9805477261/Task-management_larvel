@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header custom-header text-white p-4">
                    <h2 class="mb-1 fw-bold">
                        <i class="bi bi-plus-circle-fill me-2"></i>
                        Add New Task
                    </h2>
                    <p class="mb-0 opacity-75">Create workflow-ready tasks with assignments and files</p>
                </div>

                <div class="card-body p-5 bg-white">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="/task/store" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label class="form-label fw-semibold">Task Title</label>
                                <input type="text" name="title" value="{{ old('title') }}" class="form-control custom-input" required>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-select custom-input">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" @selected(old('status', 'Pending') === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Task Description</label>
                            <textarea name="description" class="form-control custom-input" rows="5" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Priority</label>
                                <select name="priority" class="form-select custom-input">
                                    @foreach($priorities as $priority)
                                        <option value="{{ $priority }}" @selected(old('priority', 'Medium') === $priority)>{{ $priority }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Category</label>
                                <input type="text" name="category" value="{{ old('category') }}" class="form-control custom-input">
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Due Date</label>
                                <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control custom-input">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Team Lead</label>
                                <select name="team_lead_id" class="form-select custom-input">
                                    <option value="">No team lead</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" @selected((string) old('team_lead_id') === (string) $user->id)>
                                            {{ $user->name }} ({{ $user->role }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Client Project Owner</label>
                                <select name="client_id" class="form-select custom-input">
                                    <option value="">No client attached</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>
                                            {{ $client->name }} ({{ $client->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold">Assign Employees</label>
                                <select name="assignee_ids[]" class="form-select custom-input" multiple size="5">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" @selected(in_array($user->id, old('assignee_ids', [])))>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Attachments</label>
                            <input type="file" name="attachments[]" class="form-control custom-input" multiple>
                        </div>

                        <button type="submit" class="btn save-btn w-100 py-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Save Task
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body{ background: #f1f5f9; }
    .custom-header{ background: linear-gradient(135deg,#2563eb,#06b6d4); }
    .custom-input{ border-radius: 14px; padding: 14px; border: 1px solid #d1d5db; }
    .save-btn{ background: linear-gradient(135deg,#2563eb,#06b6d4); border: none; border-radius: 14px; color: white; font-size: 18px; font-weight: 600; }
    .save-btn:hover{ color: white; transform: translateY(-2px); }
</style>

@endsection
