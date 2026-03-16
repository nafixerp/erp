@extends('layouts.app')
@section('title', 'New Currency')
@section('page-title', 'Create Currency')

@section('content')
<form method="POST" action="{{ route('currencies.store') }}">
    @csrf
    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">Code</label><input type="text" name="code" class="form-control form-control-sm" maxlength="5" required value="{{ old('code') }}" placeholder="USD"></div>
                <div class="col-md-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control form-control-sm" required value="{{ old('name') }}" placeholder="US Dollar"></div>
                <div class="col-md-2"><label class="form-label">Symbol</label><input type="text" name="symbol" class="form-control form-control-sm" maxlength="5" required value="{{ old('symbol') }}" placeholder="$"></div>
                <div class="col-md-2"><label class="form-label">Exchange Rate</label><input type="number" name="exchange_rate" class="form-control form-control-sm" step="0.000001" value="{{ old('exchange_rate', 1) }}" required></div>
                <div class="col-md-1"><label class="form-label">Base</label><select name="is_base" class="form-select form-select-sm"><option value="0">No</option><option value="1">Yes</option></select></div>
                <div class="col-md-1"><label class="form-label">Active</label><select name="active" class="form-select form-select-sm"><option value="1">Yes</option><option value="0">No</option></select></div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
        <a href="{{ route('currencies.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
    </div>
</form>
@endsection
