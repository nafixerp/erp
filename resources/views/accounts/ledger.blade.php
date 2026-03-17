@extends('layouts.app')
@section('title', 'Ledger - ' . $account->name)
@section('page-title', 'Ledger: ' . $account->name)

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small">From</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">To</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-primary">View</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead>
                <tr><th>Date</th><th>Voucher</th><th>Narration</th><th class="text-end">Debit</th><th class="text-end">Credit</th><th class="text-end">Balance</th></tr>
            </thead>
            <tbody>
                <tr class="table-info">
                    <td colspan="3" class="fw-bold">Opening Balance</td>
                    <td class="amount">{{ $openingBalance >= 0 ? number_format($openingBalance, 2) : '' }}</td>
                    <td class="amount">{{ $openingBalance < 0 ? number_format(abs($openingBalance), 2) : '' }}</td>
                    <td class="amount fw-bold">{{ number_format(abs($openingBalance), 2) }} {{ $openingBalance >= 0 ? 'Dr' : 'Cr' }}</td>
                </tr>
                @forelse($entries as $entry)
                <tr>
                    <td>{{ $entry->date->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $entry->voucher_type }}</span>
                        {{ $entry->voucher_no }}
                    </td>
                    <td>{{ $entry->narration }}</td>
                    <td class="amount">{{ $entry->debit > 0 ? number_format($entry->debit, 2) : '' }}</td>
                    <td class="amount">{{ $entry->credit > 0 ? number_format($entry->credit, 2) : '' }}</td>
                    <td class="amount fw-bold">{{ number_format($entry->running_balance, 2) }} {{ $entry->balance_type }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No entries in this period</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td colspan="3">Totals</td>
                    <td class="amount">{{ number_format($entries->sum('debit'), 2) }}</td>
                    <td class="amount">{{ number_format($entries->sum('credit'), 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
