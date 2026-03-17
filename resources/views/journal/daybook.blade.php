@extends('layouts.app')
@section('title', 'Daybook')
@section('page-title', 'Daybook')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-2"><input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">View</button></div>
        </form>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            @foreach($summary as $type => $data)
            <div class="col-md-3">
                <div class="card p-2">
                    <strong>{{ $type }}</strong>
                    <small>{{ $data['count'] }} entries | Dr: {{ number_format($data['total_debit'], 2) }} | Cr: {{ number_format($data['total_credit'], 2) }}</small>
                </div>
            </div>
            @endforeach
        </div>

        <table class="table table-sm table-striped">
            <thead><tr><th>Type</th><th>Voucher</th><th>Account</th><th class="text-end">Debit</th><th class="text-end">Credit</th><th>Narration</th></tr></thead>
            <tbody>
                @forelse($entries as $e)
                <tr>
                    <td><span class="badge bg-secondary">{{ $e->voucher_type }}</span></td>
                    <td>{{ $e->voucher_no }}</td>
                    <td>{{ $e->account->name ?? '-' }}</td>
                    <td class="amount">{{ $e->debit > 0 ? number_format($e->debit, 2) : '' }}</td>
                    <td class="amount">{{ $e->credit > 0 ? number_format($e->credit, 2) : '' }}</td>
                    <td class="small">{{ $e->narration }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No entries for this date</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="3">Total</td>
                    <td class="amount">{{ number_format($entries->sum('debit'), 2) }}</td>
                    <td class="amount">{{ number_format($entries->sum('credit'), 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
