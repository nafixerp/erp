@extends('layouts.app')
@section('title', 'Invoice ' . $sale->invoice_no)
@section('page-title', 'Sales Invoice: ' . $sale->invoice_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>Invoice Details</span>
        <div>
            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> Print</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="130">Invoice No:</th><td>{{ $sale->invoice_no }}</td></tr>
                    <tr><th>Date:</th><td>{{ $sale->date->format('d/m/Y') }}</td></tr>
                    <tr><th>Bill Type:</th><td>{{ $sale->billType->name ?? '-' }}</td></tr>
                    <tr><th>Payment:</th><td>{{ ucfirst($sale->payment_mode) }}</td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-{{ $sale->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($sale->status) }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="130">Client:</th><td><a href="{{ route('clients.show', $sale->client) }}">{{ $sale->client->name }}</a></td></tr>
                    <tr><th>GSTIN:</th><td>{{ $sale->client_gstin ?? '-' }}</td></tr>
                    <tr><th>Salesman:</th><td>{{ $sale->salesman->name ?? '-' }}</td></tr>
                    <tr><th>Place:</th><td>{{ $sale->place->name ?? '-' }}</td></tr>
                    @if($sale->vehicle_no)<tr><th>Vehicle:</th><td>{{ $sale->vehicle_no }}</td></tr>@endif
                </table>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Item</th><th>HSN</th><th class="text-end">Qty</th>
                        <th class="text-end">Rate</th><th class="text-end">Amount</th>
                        <th class="text-end">Disc</th><th class="text-end">Taxable</th>
                        <th class="text-end">SGST</th><th class="text-end">CGST</th>
                        <th class="text-end">IGST</th><th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            {{ $item->item->name ?? '-' }}
                            @if($item->color) <small class="text-muted">({{ $item->color->name }})</small> @endif
                            @if($item->size) <small class="text-muted">[{{ $item->size->name }}]</small> @endif
                        </td>
                        <td>{{ $item->hsn_code }}</td>
                        <td class="amount">{{ $item->quantity }}</td>
                        <td class="amount">{{ number_format($item->rate, 2) }}</td>
                        <td class="amount">{{ number_format($item->amount, 2) }}</td>
                        <td class="amount">{{ $item->discount_pct > 0 ? $item->discount_pct . '%' : '-' }}</td>
                        <td class="amount">{{ number_format($item->taxable_amount, 2) }}</td>
                        <td class="amount">{{ $item->sgst_amount > 0 ? number_format($item->sgst_amount, 2) : '-' }}</td>
                        <td class="amount">{{ $item->cgst_amount > 0 ? number_format($item->cgst_amount, 2) : '-' }}</td>
                        <td class="amount">{{ $item->igst_amount > 0 ? number_format($item->igst_amount, 2) : '-' }}</td>
                        <td class="amount fw-bold">{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-md-6">
                @if($sale->narration)
                    <p class="text-muted"><strong>Narration:</strong> {{ $sale->narration }}</p>
                @endif
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Subtotal:</th><td class="amount">{{ number_format($sale->subtotal, 2) }}</td></tr>
                    @if($sale->discount_amount > 0)
                    <tr><th>Discount:</th><td class="amount text-danger">-{{ number_format($sale->discount_amount, 2) }}</td></tr>
                    @endif
                    <tr><th>Taxable Amount:</th><td class="amount">{{ number_format($sale->taxable_amount, 2) }}</td></tr>
                    @if($sale->sgst_amount > 0)<tr><th>SGST:</th><td class="amount">{{ number_format($sale->sgst_amount, 2) }}</td></tr>@endif
                    @if($sale->cgst_amount > 0)<tr><th>CGST:</th><td class="amount">{{ number_format($sale->cgst_amount, 2) }}</td></tr>@endif
                    @if($sale->igst_amount > 0)<tr><th>IGST:</th><td class="amount">{{ number_format($sale->igst_amount, 2) }}</td></tr>@endif
                    @if($sale->round_off != 0)<tr><th>Round Off:</th><td class="amount">{{ number_format($sale->round_off, 2) }}</td></tr>@endif
                    @if($sale->tcs_amount > 0)<tr><th>TCS:</th><td class="amount">{{ number_format($sale->tcs_amount, 2) }}</td></tr>@endif
                    <tr class="fw-bold fs-5"><th>Net Amount:</th><td class="amount">{{ number_format($sale->net_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('sales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Sales</a>
@endsection
