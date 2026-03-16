@extends('layouts.app')
@section('title', 'Sales Orders')
@section('page-title', 'Sales Orders')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Sales Orders</span>
        <a href="{{ route('sales-orders.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Order</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Order No</th><th>Client</th><th class="text-end">Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($orders as $o)
                <tr>
                    <td>{{ $o->date->format('d/m/Y') }}</td>
                    <td><a href="{{ route('sales-orders.show', $o) }}">{{ $o->order_no }}</a></td>
                    <td>{{ $o->client->name ?? '-' }}</td>
                    <td class="amount fw-bold">{{ number_format($o->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $o->status === 'completed' ? 'success' : ($o->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($o->status) }}</span></td>
                    <td><a href="{{ route('sales-orders.show', $o) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No orders found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection
