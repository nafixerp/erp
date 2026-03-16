@extends('layouts.app')
@section('title', 'Purchase ' . $purchase->invoice_no)
@section('page-title', 'Purchase Invoice: ' . $purchase->invoice_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>Purchase Details</span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> Print</button>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="130">Invoice No:</th><td>{{ $purchase->invoice_no }}</td></tr>
                    <tr><th>Date:</th><td>{{ $purchase->date->format('d/m/Y') }}</td></tr>
                    <tr><th>Vendor Invoice:</th><td>{{ $purchase->vendor_invoice ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="130">Vendor:</th><td><a href="{{ route('clients.show', $purchase->client) }}">{{ $purchase->client->name }}</a></td></tr>
                    <tr><th>Place:</th><td>{{ $purchase->place->name ?? '-' }}</td></tr>
                    <tr><th>Payment:</th><td>{{ ucfirst($purchase->payment_mode) }}</td></tr>
                </table>
            </div>
        </div>

        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr><th>#</th><th>Item</th><th>HSN</th><th class="text-end">Qty</th><th class="text-end">Rate</th><th class="text-end">Taxable</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
                @foreach($purchase->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->item->name ?? '-' }}</td>
                    <td>{{ $item->hsn_code }}</td>
                    <td class="amount">{{ $item->quantity }}</td>
                    <td class="amount">{{ number_format($item->rate, 2) }}</td>
                    <td class="amount">{{ number_format($item->taxable_amount, 2) }}</td>
                    <td class="amount">{{ number_format($item->sgst_amount + $item->cgst_amount + $item->igst_amount, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row">
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Taxable:</th><td class="amount">{{ number_format($purchase->taxable_amount, 2) }}</td></tr>
                    @if($purchase->sgst_amount > 0)<tr><th>SGST:</th><td class="amount">{{ number_format($purchase->sgst_amount, 2) }}</td></tr>@endif
                    @if($purchase->cgst_amount > 0)<tr><th>CGST:</th><td class="amount">{{ number_format($purchase->cgst_amount, 2) }}</td></tr>@endif
                    @if($purchase->igst_amount > 0)<tr><th>IGST:</th><td class="amount">{{ number_format($purchase->igst_amount, 2) }}</td></tr>@endif
                    @if($purchase->round_off != 0)<tr><th>Round Off:</th><td class="amount">{{ number_format($purchase->round_off, 2) }}</td></tr>@endif
                    <tr class="fw-bold fs-5"><th>Net Amount:</th><td class="amount">{{ number_format($purchase->net_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
@endsection
