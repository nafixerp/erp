@extends('layouts.app')
@section('title', 'Journal Entries')
@section('page-title', 'Journal Entries')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Journal Entries</span>
        <a href="{{ route('journal.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Journal Entry</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}"></div>
            <div class="col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}"></div>
            <div class="col-md-2">
                <select name="voucher_type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    @foreach(['Sales','Purchase','Receipt','Payment','Journal','Contra','CreditNote','DebitNote','Reversal'] as $vt)
                        <option value="{{ $vt }}" {{ request('voucher_type') === $vt ? 'selected' : '' }}>{{ $vt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search..."></div>
            <div class="col-md-2"><button class="btn btn-sm btn-outline-primary">Filter</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Type</th><th>Voucher</th><th>Account</th><th class="text-end">Debit</th><th class="text-end">Credit</th><th>Narration</th></tr></thead>
            <tbody>
                @forelse($entries as $e)
                <tr>
                    <td>{{ $e->date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-secondary">{{ $e->voucher_type }}</span></td>
                    <td>{{ $e->voucher_no }}</td>
                    <td>{{ $e->account->name ?? '-' }}</td>
                    <td class="amount">{{ $e->debit > 0 ? number_format($e->debit, 2) : '' }}</td>
                    <td class="amount">{{ $e->credit > 0 ? number_format($e->credit, 2) : '' }}</td>
                    <td class="small">{{ Str::limit($e->narration, 60) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No entries found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $entries->withQueryString()->links() }}
    </div>
</div>
@endsection
