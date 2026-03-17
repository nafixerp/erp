@extends('layouts.app')
@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@section('content')
<div class="card mb-3">
    <div class="card-header">Filters</div>
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-2">
                <label class="form-label small">Module</label>
                <select name="module" class="form-select form-select-sm">
                    <option value="">All Modules</option>
                    @foreach($modules ?? [] as $module)
                        <option value="{{ $module }}" {{ request('module') === $module ? 'selected' : '' }}>{{ ucfirst($module) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">User</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">All Users</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">From Date</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">To Date</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-sm btn-outline-primary me-1">Filter</button>
                <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Activity Logs</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->user->name ?? 'System' }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($log->module) }}</span></td>
                        <td>
                            @php
                                $actionColors = [
                                    'create' => 'success',
                                    'update' => 'primary',
                                    'delete' => 'danger',
                                    'login' => 'info',
                                    'logout' => 'secondary',
                                    'view' => 'light',
                                ];
                            @endphp
                            <span class="badge bg-{{ $actionColors[$log->action] ?? 'secondary' }}">{{ ucfirst($log->action) }}</span>
                        </td>
                        <td class="small">{{ $log->description }}</td>
                        <td><code>{{ $log->ip_address }}</code></td>
                        <td class="small">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No activity logs found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->withQueryString()->links() }}
    </div>
</div>
@endsection
