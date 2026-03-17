@extends('layouts.app')
@section('title', 'Purchases')
@section('page-title', 'Purchase Invoices')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Purchase Invoices</span>
        <a href="{{ route('purchases.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Purchase</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}"></div>
            <div class="col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}"></div>
            <div class="col-md-3"><input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search..."></div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">Filter</button>
                <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr><th>Date</th><th>Invoice</th><th>Vendor</th><th class="text-end">Taxable</th><th class="text-end">Tax</th><th class="text-end">Net Amount</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($purchases as $p)
                    <tr>
                        <td>{{ $p->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('purchases.show', $p) }}">{{ $p->invoice_no }}</a></td>
                        <td>{{ $p->client->name ?? '-' }}</td>
                        <td class="amount">{{ number_format($p->taxable_amount, 2) }}</td>
                        <td class="amount">{{ number_format($p->sgst_amount + $p->cgst_amount + $p->igst_amount, 2) }}</td>
                        <td class="amount fw-bold">{{ number_format($p->net_amount, 2) }}</td>
                        <td><span class="badge bg-success">{{ ucfirst($p->status) }}</span></td>
                        <td><a href="{{ route('purchases.show', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No purchase invoices found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $purchases->withQueryString()->links() }}
    </div>
</div>
@endsection
