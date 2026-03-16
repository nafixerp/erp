@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card blue p-3">
            <div class="text-muted small">Today's Sales</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_sales, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card orange p-3">
            <div class="text-muted small">Today's Purchases</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_purchases, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card green p-3">
            <div class="text-muted small">Today's Receipts</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_collections, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card red p-3">
            <div class="text-muted small">Today's Payments</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_payments, 2) }}</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Month Sales</div>
            <div class="fs-5 fw-bold">{{ number_format($month_sales, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Month Purchases</div>
            <div class="fs-5 fw-bold">{{ number_format($month_purchases, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Customers</div>
            <div class="fs-5 fw-bold">{{ $total_customers }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Items</div>
            <div class="fs-5 fw-bold">{{ $total_items }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Recent Sales</span>
                <a href="{{ route('sales.create') }}" class="btn btn-sm btn-primary">New Sale</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Invoice</th><th>Client</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($recent_sales as $sale)
                        <tr>
                            <td>{{ $sale->date->format('d/m/Y') }}</td>
                            <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_no }}</a></td>
                            <td>{{ $sale->client->name ?? '-' }}</td>
                            <td class="amount">{{ number_format($sale->net_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No sales yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Recent Purchases</span>
                <a href="{{ route('purchases.create') }}" class="btn btn-sm btn-primary">New Purchase</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Invoice</th><th>Vendor</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($recent_purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->date->format('d/m/Y') }}</td>
                            <td><a href="{{ route('purchases.show', $purchase) }}">{{ $purchase->invoice_no }}</a></td>
                            <td>{{ $purchase->client->name ?? '-' }}</td>
                            <td class="amount">{{ number_format($purchase->net_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No purchases yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
