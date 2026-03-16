@extends('layouts.app')
@section('title', 'Challan: ' . $challan->challan_no)
@section('page-title', 'Delivery Challan: ' . $challan->challan_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Challan Details</span>
        <div>
            <button onclick="window.print()" class="btn btn-sm btn-outline-info"><i class="bi bi-printer"></i> Print</button>
            <a href="{{ route('delivery-challans.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="120">Challan No:</th><td>{{ $challan->challan_no }}</td></tr>
                    <tr><th>Date:</th><td>{{ $challan->date->format('d/m/Y') }}</td></tr>
                    <tr><th>Client:</th><td>{{ $challan->client->name ?? '-' }}</td></tr>
                    <tr><th>Status:</th><td>
                        <span class="badge bg-{{ $challan->status === 'delivered' ? 'success' : ($challan->status === 'in_transit' ? 'warning' : ($challan->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst(str_replace('_', ' ', $challan->status)) }}
                        </span>
                    </td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="120">Place:</th><td>{{ $challan->place->name ?? '-' }}</td></tr>
                    <tr><th>Vehicle No:</th><td>{{ $challan->vehicle_no ?? '-' }}</td></tr>
                    <tr><th>Transport:</th><td>{{ $challan->transport ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Items</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Rate</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($challan->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->item->name ?? '-' }}</td>
                        <td>{{ $item->color->name ?? '-' }}</td>
                        <td>{{ $item->size->name ?? '-' }}</td>
                        <td class="amount">{{ number_format($item->quantity, 2) }}</td>
                        <td class="amount">{{ number_format($item->rate, 2) }}</td>
                        <td class="amount">{{ number_format($item->quantity * $item->rate, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="6" class="text-end">Total:</td>
                        <td class="amount">{{ number_format($challan->items->sum(fn($i) => $i->quantity * $i->rate), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@if($challan->narration)
<div class="card mb-3">
    <div class="card-body">
        <strong>Narration:</strong> {{ $challan->narration }}
    </div>
</div>
@endif
@endsection
