@extends('layouts.app')
@section('title', 'Projects')
@section('page-title', 'Projects')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Projects</h5>
    <a href="{{ route('projects.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Project</a>
</div>

<div class="row g-3">
    @forelse($projects as $project)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="card-title mb-0">
                        <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">{{ $project->name }}</a>
                    </h6>
                    <span class="badge bg-{{ $project->status === 'completed' ? 'success' : ($project->status === 'in_progress' ? 'primary' : ($project->status === 'on_hold' ? 'warning' : ($project->status === 'cancelled' ? 'danger' : 'secondary'))) }}">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                </div>
                <p class="text-muted small mb-2">
                    <i class="bi bi-person"></i> {{ $project->client->name ?? '-' }}
                </p>
                <p class="small mb-2">
                    <i class="bi bi-calendar"></i> {{ $project->start_date?->format('d/m/Y') }} - {{ $project->end_date?->format('d/m/Y') }}
                </p>
                <p class="small mb-2">
                    <i class="bi bi-wallet2"></i> Budget: {{ number_format($project->budget, 2) }}
                </p>

                @php
                    $totalTasks = $project->tasks->count();
                    $completedTasks = $project->tasks->where('status', 'completed')->count();
                    $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                @endphp
                <div class="mb-1 d-flex justify-content-between small">
                    <span>Progress</span>
                    <span>{{ $completedTasks }}/{{ $totalTasks }} tasks</span>
                </div>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-{{ $progress == 100 ? 'success' : 'primary' }}" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top-0 text-end">
                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this project?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-kanban fs-1 d-block mb-2"></i>
                No projects found. <a href="{{ route('projects.create') }}">Create one</a>.
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($projects->hasPages())
<div class="mt-3">
    {{ $projects->links() }}
</div>
@endif
@endsection
