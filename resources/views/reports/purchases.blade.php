@extends('layouts.app')
@section('title', 'Purchase Report')
@section('page-title', 'Purchase Report')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}"></div>
            <div class="col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">Generate</button></div>
        </form>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-2"><div class="card p-2 text-center"><small class="text-muted">Invoices</small><div class="fw-bold">{{ $summary['count'] }}</div></div></div>
            <div class="col-md-2"><div class="card p-2 text-center"><small class="text-muted">Taxable</small><div class="fw-bold">{{ number_format($summary['taxable'], 2) }}</div></div></div>
            <div class="col-md-2"><div class="card p-2 text-center bg-warning"><small>Total</small><div class="fw-bold">{{ number_format($summary['total'], 2) }}</div></div></div>
        </div>
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Invoice</th><th>Vendor</th><th class="text-end">Taxable</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead>
            <tbody>
                @foreach($purchases as $p)
                <tr>
                    <td>{{ $p->date->format('d/m/Y') }}</td>
                    <td><a href="{{ route('purchases.show', $p) }}">{{ $p->invoice_no }}</a></td>
                    <td>{{ $p->client->name ?? '-' }}</td>
                    <td class="amount">{{ number_format($p->taxable_amount, 2) }}</td>
                    <td class="amount">{{ number_format($p->sgst_amount + $p->cgst_amount + $p->igst_amount, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($p->net_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
