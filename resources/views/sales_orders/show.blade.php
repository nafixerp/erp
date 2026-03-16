@extends('layouts.app')
@section('title', 'Order ' . $order->order_no)
@section('page-title', 'Sales Order: ' . $order->order_no)

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Order No:</th><td>{{ $order->order_no }}</td></tr>
                    <tr><th>Date:</th><td>{{ $order->date->format('d/m/Y') }}</td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-warning">{{ ucfirst($order->status) }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Client:</th><td>{{ $order->client->name }}</td></tr>
                    <tr><th>Delivery:</th><td>{{ $order->delivery_date?->format('d/m/Y') ?? '-' }}</td></tr>
                    <tr><th>Total:</th><td class="fw-bold fs-5">{{ number_format($order->total_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
        <table class="table table-sm table-bordered">
            <thead class="table-light"><tr><th>#</th><th>Item</th><th class="text-end">Qty</th><th class="text-end">Dispatched</th><th class="text-end">Rate</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td><td>{{ $item->item->name ?? '-' }}</td>
                    <td class="amount">{{ $item->quantity }}</td><td class="amount">{{ $item->dispatched_qty }}</td>
                    <td class="amount">{{ number_format($item->rate, 2) }}</td><td class="amount">{{ number_format($item->amount, 2) }}</td>
                    <td><span class="badge bg-{{ $item->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($item->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<a href="{{ route('sales-orders.index') }}" class="btn btn-outline-secondary">Back</a>
@endsection
