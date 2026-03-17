@extends('layouts.app')
@section('title', 'Receipts')
@section('page-title', 'Receipts / Collections')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Receipts</span>
        <a href="{{ route('collections.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Receipt</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}"></div>
            <div class="col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-outline-primary">Filter</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Receipt No</th><th>Client</th><th>Mode</th><th class="text-end">Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($collections as $c)
                <tr>
                    <td>{{ $c->date->format('d/m/Y') }}</td>
                    <td>{{ $c->receipt_no }}</td>
                    <td>{{ $c->client->name ?? '-' }}</td>
                    <td>{{ ucfirst($c->payment_mode) }}</td>
                    <td class="amount fw-bold">{{ number_format($c->amount, 2) }}</td>
                    <td><span class="badge bg-success">{{ ucfirst($c->status) }}</span></td>
                    <td><a href="{{ route('collections.show', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No receipts found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $collections->withQueryString()->links() }}
    </div>
</div>
@endsection
