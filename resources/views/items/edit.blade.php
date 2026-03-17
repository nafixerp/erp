@extends('layouts.app')
@section('title', 'Edit Item')
@section('page-title', 'Edit Item: ' . $item->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('items.update', $item) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Code</label><input type="text" name="code" class="form-control" value="{{ $item->code }}" required></div>
                <div class="col-md-4"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $item->name }}" required></div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">None</option>
                        @foreach($categories as $c)<option value="{{ $c->id }}" {{ $item->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Unit</label>
                    <select name="unit_id" class="form-select">
                        @foreach($units as $u)<option value="{{ $u->id }}" {{ $item->unit_id == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="text" name="hsn_code" class="form-control form-control-sm" value="{{ $item->hsn_code }}" placeholder="HSN"></div>
                <div class="col-md-2">
                    <select name="tax_group_id" class="form-select form-select-sm">
                        <option value="">No Tax</option>
                        @foreach($taxGroups as $tg)<option value="{{ $tg->id }}" {{ $item->tax_group_id == $tg->id ? 'selected' : '' }}>{{ $tg->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <hr>
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label small">MRP</label><input type="number" name="mrp" class="form-control form-control-sm" step="0.01" value="{{ $item->mrp }}"></div>
                <div class="col-md-2"><label class="form-label small">Retail</label><input type="number" name="retail_rate" class="form-control form-control-sm" step="0.01" value="{{ $item->retail_rate }}"></div>
                <div class="col-md-2"><label class="form-label small">Wholesale</label><input type="number" name="wholesale_rate" class="form-control form-control-sm" step="0.01" value="{{ $item->wholesale_rate }}"></div>
                <div class="col-md-2"><label class="form-label small">Purchase</label><input type="number" name="purchase_rate" class="form-control form-control-sm" step="0.01" value="{{ $item->purchase_rate }}"></div>
                <div class="col-md-2">
                    <div class="form-check mt-4"><input type="checkbox" name="track_color" value="1" class="form-check-input" {{ $item->track_color ? 'checked' : '' }}><label class="form-check-label">Track Color</label></div>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" class="form-check-input" {{ $item->active ? 'checked' : '' }}><label class="form-check-label">Active</label>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Item</button>
                <a href="{{ route('items.show', $item) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
