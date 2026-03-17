@extends('layouts.app')
@section('title', 'Edit Client')
@section('page-title', 'Edit Client: ' . $client->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ $client->name }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="customer" {{ $client->type === 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="vendor" {{ $client->type === 'vendor' ? 'selected' : '' }}>Vendor</option>
                        <option value="both" {{ $client->type === 'both' ? 'selected' : '' }}>Both</option>
                    </select>
                </div>
                <div class="col-md-3"><input type="text" name="alias" class="form-control" value="{{ $client->alias }}" placeholder="Alias"></div>
                <div class="col-md-3">
                    <label class="form-label">Group</label>
                    <select name="group_id" class="form-select">
                        <option value="">None</option>
                        @foreach($groups as $g)<option value="{{ $g->id }}" {{ $client->group_id == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <hr>
            <div class="row g-3">
                <div class="col-md-4"><input type="text" name="address1" class="form-control form-control-sm" value="{{ $client->address1 }}" placeholder="Address 1"></div>
                <div class="col-md-4"><input type="text" name="address2" class="form-control form-control-sm" value="{{ $client->address2 }}" placeholder="Address 2"></div>
                <div class="col-md-3"><input type="text" name="city" class="form-control form-control-sm" value="{{ $client->city }}" placeholder="City"></div>
                <div class="col-md-2"><input type="text" name="phone" class="form-control form-control-sm" value="{{ $client->phone }}" placeholder="Phone"></div>
                <div class="col-md-2"><input type="text" name="mobile" class="form-control form-control-sm" value="{{ $client->mobile }}" placeholder="Mobile"></div>
                <div class="col-md-3"><input type="email" name="email" class="form-control form-control-sm" value="{{ $client->email }}" placeholder="Email"></div>
                <div class="col-md-2"><input type="text" name="gstin" class="form-control form-control-sm" value="{{ $client->gstin }}" placeholder="GSTIN"></div>
                <div class="col-md-2"><input type="text" name="pan" class="form-control form-control-sm" value="{{ $client->pan }}" placeholder="PAN"></div>
            </div>
            <hr>
            <div class="row g-3">
                <div class="col-md-2"><input type="number" name="credit_limit" class="form-control form-control-sm" step="0.01" value="{{ $client->credit_limit }}" placeholder="Credit Limit"></div>
                <div class="col-md-2"><input type="number" name="credit_days" class="form-control form-control-sm" value="{{ $client->credit_days }}" placeholder="Credit Days"></div>
                <div class="col-md-2"><input type="number" name="discount_pct" class="form-control form-control-sm" step="0.01" value="{{ $client->discount_pct }}" placeholder="Disc%"></div>
                <div class="col-md-2">
                    <select name="state_id" class="form-select form-select-sm">
                        <option value="">State</option>
                        @foreach($states as $s)<option value="{{ $s->id }}" {{ $client->state_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-2">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" class="form-check-input" {{ $client->active ? 'checked' : '' }}>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Client</button>
                <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
