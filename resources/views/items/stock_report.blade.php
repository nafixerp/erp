@extends('layouts.app')
@section('title', 'Stock Report')
@section('page-title', 'Stock Report')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <select name="place_id" class="form-select form-select-sm">
                    <option value="">All Locations</option>
                    @foreach($places as $p)
                        <option value="{{ $p->id }}" {{ request('place_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>Item Code</th><th>Item Name</th><th>Place</th><th>Color</th><th>Size</th><th class="text-end">Quantity</th><th class="text-end">Value</th></tr></thead>
            <tbody>
                @php $totalQty = 0; $totalVal = 0; @endphp
                @forelse($stocks as $stock)
                <tr>
                    <td>{{ $stock->item->code ?? '-' }}</td>
                    <td>{{ $stock->item->name ?? '-' }}</td>
                    <td>{{ $stock->place->name ?? '-' }}</td>
                    <td>{{ $stock->color->name ?? '-' }}</td>
                    <td>{{ $stock->size->name ?? '-' }}</td>
                    <td class="amount">{{ number_format($stock->quantity, 3) }}</td>
                    <td class="amount">{{ number_format($stock->value, 2) }}</td>
                </tr>
                @php $totalQty += $stock->quantity; $totalVal += $stock->value; @endphp
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No stock data</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td colspan="5">Total</td>
                    <td class="amount">{{ number_format($totalQty, 3) }}</td>
                    <td class="amount">{{ number_format($totalVal, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
