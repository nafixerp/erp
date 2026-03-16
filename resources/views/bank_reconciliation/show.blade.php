@extends('layouts.app')
@section('title', 'Bank Reconciliation')
@section('page-title', 'Bank Reconciliation Details')

@section('content')
{{-- Reconciliation Header --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <small class="text-muted">Account</small>
                <div class="fw-bold">{{ $reconciliation->account->name ?? '-' }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Statement Date</small>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($reconciliation->statement_date)->format('d M Y') }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Statement Balance</small>
                <div class="fw-bold">{{ number_format($reconciliation->statement_balance, 2) }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Book Balance</small>
                <div class="fw-bold">{{ number_format($reconciliation->book_balance, 2) }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Difference</small>
                <div class="fw-bold {{ abs($reconciliation->difference) > 0.01 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($reconciliation->difference, 2) }}
                </div>
            </div>
            <div class="col-md-1">
                <small class="text-muted">Status</small>
                <div>
                    <span class="badge bg-{{ $reconciliation->is_reconciled ? 'success' : 'warning' }}">
                        {{ $reconciliation->is_reconciled ? 'Reconciled' : 'Pending' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Journal Entries --}}
<form method="POST" action="{{ route('bank-reconciliation.reconcile', $reconciliation) }}">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Journal Entries</span>
            <div>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="checkAll">Check All</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="uncheckAll">Uncheck All</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                            </th>
                            <th>Date</th>
                            <th>Voucher</th>
                            <th>Narration</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <th style="width: 140px;">Clearance Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                        <tr>
                            <td>
                                <input type="checkbox" name="entries[{{ $entry->id }}][reconciled]" value="1"
                                    class="form-check-input entry-check"
                                    {{ $entry->is_reconciled ? 'checked' : '' }}>
                                <input type="hidden" name="entries[{{ $entry->id }}][id]" value="{{ $entry->id }}">
                            </td>
                            <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                            <td>{{ $entry->voucher_number ?? $entry->reference ?? '-' }}</td>
                            <td>{{ $entry->narration ?? $entry->description ?? '-' }}</td>
                            <td class="text-end">{{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}</td>
                            <td class="text-end">{{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}</td>
                            <td>
                                <input type="date" name="entries[{{ $entry->id }}][clearance_date]"
                                    class="form-control form-control-sm"
                                    value="{{ $entry->clearance_date ?? '' }}">
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No journal entries found for this account</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Reconciliation</button>
        <a href="{{ route('bank-reconciliation.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('selectAll')?.addEventListener('change', function() {
        document.querySelectorAll('.entry-check').forEach(cb => cb.checked = this.checked);
    });
    document.getElementById('checkAll')?.addEventListener('click', function() {
        document.querySelectorAll('.entry-check').forEach(cb => cb.checked = true);
        document.getElementById('selectAll').checked = true;
    });
    document.getElementById('uncheckAll')?.addEventListener('click', function() {
        document.querySelectorAll('.entry-check').forEach(cb => cb.checked = false);
        document.getElementById('selectAll').checked = false;
    });
</script>
@endpush
@endsection
