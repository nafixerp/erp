@extends('layouts.app')
@section('title', 'Bank Reconciliation')
@section('page-title', 'Bank Reconciliation')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Reconciliations</span>
        <a href="{{ route('bank-reconciliation.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Reconciliation</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead>
                <tr>
                    <th>Account</th>
                    <th>Statement Date</th>
                    <th class="text-end">Statement Balance</th>
                    <th class="text-end">Book Balance</th>
                    <th class="text-end">Difference</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($reconciliations as $rec)
                <tr>
                    <td>{{ $rec->account->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($rec->statement_date)->format('d M Y') }}</td>
                    <td class="text-end">{{ number_format($rec->statement_balance, 2) }}</td>
                    <td class="text-end">{{ number_format($rec->book_balance, 2) }}</td>
                    <td class="text-end {{ abs($rec->difference) > 0.01 ? 'text-danger fw-bold' : 'text-success' }}">
                        {{ number_format($rec->difference, 2) }}
                    </td>
                    <td>
                        <span class="badge bg-{{ $rec->is_reconciled ? 'success' : 'warning' }}">
                            {{ $rec->is_reconciled ? 'Reconciled' : 'Pending' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('bank-reconciliation.show', $rec) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No reconciliations found</td></tr>
                @endforelse
            </tbody>
        </table>

        @if(method_exists($reconciliations, 'links'))
            {{ $reconciliations->withQueryString()->links() }}
        @endif
    </div>
</div>
@endsection
