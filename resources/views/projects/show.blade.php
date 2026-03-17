@extends('layouts.app')
@section('title', $project->name)
@section('page-title', 'Project: ' . $project->name)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Project Details</span>
        <div>
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="120">Name:</th><td>{{ $project->name }}</td></tr>
                    <tr><th>Client:</th><td>{{ $project->client->name ?? '-' }}</td></tr>
                    <tr><th>Manager:</th><td>{{ $project->manager->name ?? '-' }}</td></tr>
                    <tr><th>Status:</th><td>
                        <span class="badge bg-{{ $project->status === 'completed' ? 'success' : ($project->status === 'in_progress' ? 'primary' : ($project->status === 'on_hold' ? 'warning' : ($project->status === 'cancelled' ? 'danger' : 'secondary'))) }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="120">Start Date:</th><td>{{ $project->start_date?->format('d/m/Y') }}</td></tr>
                    <tr><th>End Date:</th><td>{{ $project->end_date?->format('d/m/Y') }}</td></tr>
                    <tr><th>Budget:</th><td class="amount">{{ number_format($project->budget, 2) }}</td></tr>
                    <tr><th>Cost:</th><td class="amount">{{ number_format($project->cost ?? 0, 2) }}</td></tr>
                </table>
            </div>
            @if($project->description)
            <div class="col-12">
                <p class="text-muted">{{ $project->description }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Task Board --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Task Board</h6>
    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addTaskModal"><i class="bi bi-plus"></i> Add Task</button>
</div>

<div class="row g-3">
    @php
        $pending = $project->tasks->where('status', 'pending');
        $inProgress = $project->tasks->where('status', 'in_progress');
        $completed = $project->tasks->where('status', 'completed');
    @endphp

    {{-- Pending Column --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-secondary bg-opacity-10">
                <span class="fw-bold">Pending</span>
                <span class="badge bg-secondary ms-1">{{ $pending->count() }}</span>
            </div>
            <div class="card-body p-2" style="min-height: 200px; max-height: 500px; overflow-y: auto;">
                @foreach($pending as $task)
                <div class="card mb-2">
                    <div class="card-body p-2">
                        <h6 class="card-title small mb-1">{{ $task->title }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="bi bi-person"></i> {{ $task->assignee->name ?? '-' }}</small>
                            <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }} badge-sm">{{ ucfirst($task->priority) }}</span>
                        </div>
                        @if($task->due_date)
                        <small class="text-muted"><i class="bi bi-calendar"></i> {{ $task->due_date->format('d/m/Y') }}</small>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- In Progress Column --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary bg-opacity-10">
                <span class="fw-bold">In Progress</span>
                <span class="badge bg-primary ms-1">{{ $inProgress->count() }}</span>
            </div>
            <div class="card-body p-2" style="min-height: 200px; max-height: 500px; overflow-y: auto;">
                @foreach($inProgress as $task)
                <div class="card mb-2">
                    <div class="card-body p-2">
                        <h6 class="card-title small mb-1">{{ $task->title }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="bi bi-person"></i> {{ $task->assignee->name ?? '-' }}</small>
                            <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }} badge-sm">{{ ucfirst($task->priority) }}</span>
                        </div>
                        @if($task->due_date)
                        <small class="text-muted"><i class="bi bi-calendar"></i> {{ $task->due_date->format('d/m/Y') }}</small>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Completed Column --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success bg-opacity-10">
                <span class="fw-bold">Completed</span>
                <span class="badge bg-success ms-1">{{ $completed->count() }}</span>
            </div>
            <div class="card-body p-2" style="min-height: 200px; max-height: 500px; overflow-y: auto;">
                @foreach($completed as $task)
                <div class="card mb-2">
                    <div class="card-body p-2">
                        <h6 class="card-title small mb-1">{{ $task->title }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="bi bi-person"></i> {{ $task->assignee->name ?? '-' }}</small>
                            <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }} badge-sm">{{ ucfirst($task->priority) }}</span>
                        </div>
                        @if($task->due_date)
                        <small class="text-muted"><i class="bi bi-calendar"></i> {{ $task->due_date->format('d/m/Y') }}</small>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Add Task Modal --}}
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('projects.tasks.store', $project) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Assigned To</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">Select Staff</option>
                                @foreach($staff as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Add Task</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
