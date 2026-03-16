@extends('layouts.app')
@section('title', 'New Item')
@section('page-title', 'Create Item')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('items.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code', $nextCode) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">None</option>
                        @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Unit</label>
                    <select name="unit_id" class="form-select">
                        <option value="">Select</option>
                        @foreach($units as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-2">
                    <label class="form-label">HSN Code</label>
                    <input type="text" name="hsn_code" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tax Group</label>
                    <select name="tax_group_id" class="form-select form-select-sm">
                        <option value="">None</option>
                        @foreach($taxGroups as $tg)<option value="{{ $tg->id }}">{{ $tg->name }} ({{ $tg->sgst_rate + $tg->cgst_rate }}%)</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Section</label>
                    <select name="section_id" class="form-select form-select-sm">
                        <option value="">None</option>
                        @foreach($sections as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4"><input type="checkbox" name="track_color" value="1" class="form-check-input"><label class="form-check-label">Track Color</label></div>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4"><input type="checkbox" name="track_size" value="1" class="form-check-input"><label class="form-check-label">Track Size</label></div>
                </div>
            </div>

            <hr>
            <h6>Rates</h6>
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label small">MRP</label><input type="number" name="mrp" class="form-control form-control-sm" step="0.01" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Retail Rate</label><input type="number" name="retail_rate" class="form-control form-control-sm" step="0.01" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Wholesale</label><input type="number" name="wholesale_rate" class="form-control form-control-sm" step="0.01" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Special</label><input type="number" name="special_rate" class="form-control form-control-sm" step="0.01" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Purchase Rate</label><input type="number" name="purchase_rate" class="form-control form-control-sm" step="0.01" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Discount %</label><input type="number" name="discount_pct" class="form-control form-control-sm" step="0.01" value="0"></div>
            </div>

            <hr>
            <h6>Stock Levels</h6>
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label small">Min Stock</label><input type="number" name="min_stock" class="form-control form-control-sm" step="0.001" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Max Stock</label><input type="number" name="max_stock" class="form-control form-control-sm" step="0.001" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Reorder Level</label><input type="number" name="reorder_level" class="form-control form-control-sm" step="0.001" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Opening Stock</label><input type="number" name="opening_stock" class="form-control form-control-sm" step="0.001" value="0"></div>
                <div class="col-md-2"><label class="form-label small">Opening Value</label><input type="number" name="opening_value" class="form-control form-control-sm" step="0.01" value="0"></div>
                <div class="col-md-2">
                    <label class="form-label small">Place</label>
                    <select name="place_id" class="form-select form-select-sm">
                        @foreach($places as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                    </select>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Item</button>
                <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
