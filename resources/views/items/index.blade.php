@extends('layouts.app')
@section('title', 'Items')
@section('page-title', 'Items / Inventory')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Items</span>
        <a href="{{ route('items.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Item</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3"><input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search code, name, HSN..."></div>
            <div class="col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-sm btn-outline-primary">Filter</button></div>
        </form>

        <table class="table table-sm table-hover">
            <thead><tr><th>Code</th><th>Name</th><th>Category</th><th>Unit</th><th>HSN</th><th class="text-end">MRP</th><th class="text-end">Retail</th><th class="text-end">Stock</th><th></th></tr></thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->code }}</td>
                    <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>{{ $item->unit->symbol ?? $item->unit->name ?? '-' }}</td>
                    <td>{{ $item->hsn_code }}</td>
                    <td class="amount">{{ number_format($item->mrp, 2) }}</td>
                    <td class="amount">{{ number_format($item->retail_rate, 2) }}</td>
                    <td class="amount">{{ number_format($item->total_stock, 3) }}</td>
                    <td>
                        <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No items found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $items->withQueryString()->links() }}
    </div>
</div>
@endsection
