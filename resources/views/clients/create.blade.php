@extends('layouts.app')
@section('title', 'New Client')
@section('page-title', 'Create Client')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('clients.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="customer">Customer</option>
                        <option value="vendor">Vendor</option>
                        <option value="both">Both</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Alias</label>
                    <input type="text" name="alias" class="form-control" value="{{ old('alias') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Group</label>
                    <select name="group_id" class="form-select">
                        <option value="">None</option>
                        @foreach($groups as $g)<option value="{{ $g->id }}">{{ $g->name }}</option>@endforeach
                    </select>
                </div>
            </div>

            <hr>
            <h6>Address</h6>
            <div class="row g-3">
                <div class="col-md-4"><input type="text" name="address1" class="form-control form-control-sm" placeholder="Address Line 1"></div>
                <div class="col-md-4"><input type="text" name="address2" class="form-control form-control-sm" placeholder="Address Line 2"></div>
                <div class="col-md-4"><input type="text" name="address3" class="form-control form-control-sm" placeholder="Address Line 3"></div>
                <div class="col-md-3"><input type="text" name="city" class="form-control form-control-sm" placeholder="City"></div>
                <div class="col-md-3">
                    <select name="state_id" class="form-select form-select-sm">
                        <option value="">Select State</option>
                        @foreach($states as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="text" name="pincode" class="form-control form-control-sm" placeholder="Pincode"></div>
            </div>

            <hr>
            <h6>Contact & Tax</h6>
            <div class="row g-3">
                <div class="col-md-2"><input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone"></div>
                <div class="col-md-2"><input type="text" name="mobile" class="form-control form-control-sm" placeholder="Mobile"></div>
                <div class="col-md-3"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email"></div>
                <div class="col-md-2"><input type="text" name="gstin" class="form-control form-control-sm" placeholder="GSTIN"></div>
                <div class="col-md-2"><input type="text" name="pan" class="form-control form-control-sm" placeholder="PAN"></div>
            </div>

            <hr>
            <h6>Credit & Commercial</h6>
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small">Credit Limit</label>
                    <input type="number" name="credit_limit" class="form-control form-control-sm" step="0.01" value="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Credit Days</label>
                    <input type="number" name="credit_days" class="form-control form-control-sm" value="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Opening Bal</label>
                    <input type="number" name="opening_balance" class="form-control form-control-sm" step="0.01" value="0">
                </div>
                <div class="col-md-1">
                    <label class="form-label small">Type</label>
                    <select name="opening_type" class="form-select form-select-sm">
                        <option value="Dr">Dr</option>
                        <option value="Cr">Cr</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Discount %</label>
                    <input type="number" name="discount_pct" class="form-control form-control-sm" step="0.01" value="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Rate Type</label>
                    <select name="rate_type_id" class="form-select form-select-sm">
                        <option value="">Default</option>
                        @foreach($rateTypes as $rt)<option value="{{ $rt->id }}">{{ $rt->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Salesman</label>
                    <select name="salesman_id" class="form-select form-select-sm">
                        <option value="">None</option>
                        @foreach($salesmen as $sm)<option value="{{ $sm->id }}">{{ $sm->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Route</label>
                    <select name="route_id" class="form-select form-select-sm">
                        <option value="">None</option>
                        @foreach($routes as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="tcs_applicable" value="1" class="form-check-input">
                        <label class="form-check-label">TCS Applicable</label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control form-control-sm" rows="2"></textarea>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Client</button>
                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
