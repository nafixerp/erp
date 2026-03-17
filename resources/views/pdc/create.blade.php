@extends('layouts.app')
@section('title', __('messages.new_pdc'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.new_pdc') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('pdc.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">{{ __('messages.type') }} *</label><select name="type" class="form-select form-select-sm" required><option value="received">{{ __('messages.received') }}</option><option value="issued">{{ __('messages.issued') }}</option></select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.date') }} *</label><input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.client') }} *</label><select name="client_id" class="form-select form-select-sm" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.account') }}</label><select name="account_id" class="form-select form-select-sm">@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-3"><label class="form-label">{{ __('messages.cheque_no') }} *</label><input type="text" name="cheque_no" class="form-control form-control-sm" required></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.cheque_date') }} *</label><input type="date" name="cheque_date" class="form-control form-control-sm" required></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.bank') }}</label><input type="text" name="bank_name" class="form-control form-control-sm"></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.amount') }} *</label><input type="number" step="0.01" name="amount" class="form-control form-control-sm" required></div>
            </div>
            <div class="row g-3 mt-1"><div class="col-12"><label class="form-label">{{ __('messages.narration') }}</label><input type="text" name="narration" class="form-control form-control-sm"></div></div>
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save') }}</button></div>
        </form>
    </div>
</div>
@endsection
