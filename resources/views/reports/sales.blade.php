@extends('layouts.app')
@section('title', 'Sales Report')
@section('page-title', 'Sales Report')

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
            <div class="col-md-2"><div class="card p-2 text-center"><small class="text-muted">SGST</small><div class="fw-bold">{{ number_format($summary['sgst'], 2) }}</div></div></div>
            <div class="col-md-2"><div class="card p-2 text-center"><small class="text-muted">CGST</small><div class="fw-bold">{{ number_format($summary['cgst'], 2) }}</div></div></div>
            <div class="col-md-2"><div class="card p-2 text-center"><small class="text-muted">IGST</small><div class="fw-bold">{{ number_format($summary['igst'], 2) }}</div></div></div>
            <div class="col-md-2"><div class="card p-2 text-center bg-primary text-white"><small>Total</small><div class="fw-bold">{{ number_format($summary['total'], 2) }}</div></div></div>
        </div>
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Invoice</th><th>Client</th><th class="text-end">Taxable</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead>
            <tbody>
                @foreach($sales as $s)
                <tr>
                    <td>{{ $s->date->format('d/m/Y') }}</td>
                    <td><a href="{{ route('sales.show', $s) }}">{{ $s->invoice_no }}</a></td>
                    <td>{{ $s->client->name ?? '-' }}</td>
                    <td class="amount">{{ number_format($s->taxable_amount, 2) }}</td>
                    <td class="amount">{{ number_format($s->sgst_amount + $s->cgst_amount + $s->igst_amount, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($s->net_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
