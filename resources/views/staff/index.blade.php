@extends('layouts.app')
@section('title', 'Staff')
@section('page-title', 'Staff Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Staff</span>
        <a href="{{ route('staff.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Staff</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                    <tr>
                        <td><a href="{{ route('staff.show', $member) }}">{{ $member->name }}</a></td>
                        <td>{{ $member->department ?? '-' }}</td>
                        <td>{{ $member->designation ?? '-' }}</td>
                        <td>{{ $member->phone ?? '-' }}</td>
                        <td>{{ $member->email ?? '-' }}</td>
                        <td>{{ $member->join_date?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            @if($member->active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('staff.show', $member) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No staff members found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($staff->hasPages())
        {{ $staff->links() }}
        @endif
    </div>
</div>
@endsection
