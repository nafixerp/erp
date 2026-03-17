@extends('layouts.app')
@section('title', $item->name)
@section('page-title', 'Item: ' . $item->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span>Item Details</span>
                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr><th>Code:</th><td>{{ $item->code }}</td></tr>
                            <tr><th>Name:</th><td>{{ $item->name }}</td></tr>
                            <tr><th>Category:</th><td>{{ $item->category->name ?? '-' }}</td></tr>
                            <tr><th>Unit:</th><td>{{ $item->unit->name ?? '-' }}</td></tr>
                            <tr><th>HSN:</th><td>{{ $item->hsn_code }}</td></tr>
                            <tr><th>Tax Group:</th><td>{{ $item->taxGroup->name ?? '-' }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr><th>MRP:</th><td class="amount">{{ number_format($item->mrp, 2) }}</td></tr>
                            <tr><th>Retail:</th><td class="amount">{{ number_format($item->retail_rate, 2) }}</td></tr>
                            <tr><th>Wholesale:</th><td class="amount">{{ number_format($item->wholesale_rate, 2) }}</td></tr>
                            <tr><th>Purchase:</th><td class="amount">{{ number_format($item->purchase_rate, 2) }}</td></tr>
                            <tr><th>Total Stock:</th><td class="amount fw-bold fs-5">{{ number_format($item->total_stock, 3) }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Stock by Location</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Place</th><th>Color</th><th>Size</th><th class="text-end">Qty</th></tr></thead>
                    <tbody>
                        @forelse($item->stocks as $stock)
                        <tr>
                            <td>{{ $stock->place->name ?? '-' }}</td>
                            <td>{{ $stock->color->name ?? '-' }}</td>
                            <td>{{ $stock->size->name ?? '-' }}</td>
                            <td class="amount">{{ number_format($stock->quantity, 3) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-2">No stock</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
