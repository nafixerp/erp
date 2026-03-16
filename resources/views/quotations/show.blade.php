@extends('layouts.app')
@section('title', 'Quotation ' . $quotation->quotation_no)
@section('page-title', 'Quotation: ' . $quotation->quotation_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>Quotation Details</span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> Print</button>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Quotation No:</th><td>{{ $quotation->quotation_no }}</td></tr>
                    <tr><th>Date:</th><td>{{ $quotation->date->format('d/m/Y') }}</td></tr>
                    <tr><th>Valid Until:</th><td>{{ $quotation->valid_until?->format('d/m/Y') ?? '-' }}</td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-secondary">{{ ucfirst($quotation->status) }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Client:</th><td>{{ $quotation->client->name }}</td></tr>
                    <tr><th>Subject:</th><td>{{ $quotation->subject ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
        <table class="table table-sm table-bordered">
            <thead class="table-light"><tr><th>#</th><th>Item</th><th class="text-end">Qty</th><th class="text-end">Rate</th><th class="text-end">Amount</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead>
            <tbody>
                @foreach($quotation->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td><td>{{ $item->item->name ?? '-' }}</td>
                    <td class="amount">{{ $item->quantity }}</td><td class="amount">{{ number_format($item->rate, 2) }}</td>
                    <td class="amount">{{ number_format($item->amount, 2) }}</td><td class="amount">{{ number_format($item->tax_amount, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-end"><strong>Total: {{ number_format($quotation->total_amount, 2) }}</strong></div>
        @if($quotation->terms)<hr><h6>Terms & Conditions</h6><p>{{ $quotation->terms }}</p>@endif
    </div>
</div>
<a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">Back</a>
@endsection
