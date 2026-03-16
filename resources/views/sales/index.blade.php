@extends('layouts.app')
@section('title', 'Sales')
@section('page-title', 'Sales Invoices')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Sales Invoices</span>
        <a href="{{ route('sales.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Sale</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}" placeholder="From">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}" placeholder="To">
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search invoice or client...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">Filter</button>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>Date</th><th>Invoice No</th><th>Client</th><th>Bill Type</th>
                        <th class="text-end">Taxable</th><th class="text-end">Tax</th>
                        <th class="text-end">Net Amount</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td>{{ $sale->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_no }}</a></td>
                        <td>{{ $sale->client->name ?? '-' }}</td>
                        <td>{{ $sale->billType->name ?? '-' }}</td>
                        <td class="amount">{{ number_format($sale->taxable_amount, 2) }}</td>
                        <td class="amount">{{ number_format($sale->sgst_amount + $sale->cgst_amount + $sale->igst_amount, 2) }}</td>
                        <td class="amount fw-bold">{{ number_format($sale->net_amount, 2) }}</td>
                        <td><span class="badge bg-{{ $sale->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($sale->status) }}</span></td>
                        <td>
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No sales invoices found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $sales->withQueryString()->links() }}
    </div>
</div>
@endsection
