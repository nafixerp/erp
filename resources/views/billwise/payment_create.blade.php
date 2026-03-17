@extends('layouts.app')
@section('title', __('messages.new_billwise_payment'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.new_billwise_payment') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('billwise-payments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">{{ __('messages.date') }} *</label><input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.client') }} *</label><select name="client_id" class="form-select form-select-sm" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.payment_mode') }}</label><select name="payment_mode" class="form-select form-select-sm"><option value="cash">{{ __('messages.cash') }}</option><option value="bank">{{ __('messages.bank') }}</option><option value="cheque">{{ __('messages.cheque') }}</option></select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.account') }}</label><select name="account_id" class="form-select form-select-sm">@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
            </div>
            <div class="row g-3 mt-1"><div class="col-12"><label class="form-label">{{ __('messages.narration') }}</label><input type="text" name="narration" class="form-control form-control-sm"></div></div>
            <h6 class="mt-3">{{ __('messages.bill_allocation') }}</h6>
            <div id="billsArea"><p class="text-muted">{{ __('messages.select_client_to_load_bills') }}</p></div>
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save') }}</button></div>
        </form>
    </div>
</div>
@endsection
