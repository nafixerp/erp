@extends('layouts.app')
@section('title', 'Budgets')
@section('page-title', 'Budgets')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Budgets</span>
        <a href="{{ route('budgets.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Budget</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Financial Year</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($budgets as $budget)
                <tr>
                    <td>{{ $budget->name }}</td>
                    <td>{{ $budget->financial_year }}</td>
                    <td>{{ \Carbon\Carbon::parse($budget->start_date)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($budget->end_date)->format('d M Y') }}</td>
                    <td>
                        @php
                            $statusColors = ['draft' => 'warning', 'active' => 'success', 'closed' => 'secondary', 'approved' => 'info'];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$budget->status] ?? 'secondary' }}">{{ ucfirst($budget->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('budgets.show', $budget) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No budgets found</td></tr>
                @endforelse
            </tbody>
        </table>

        @if(method_exists($budgets, 'links'))
            {{ $budgets->withQueryString()->links() }}
        @endif
    </div>
</div>
@endsection
