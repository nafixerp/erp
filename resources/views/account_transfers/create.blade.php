@extends('layouts.app')
@section('title', __('messages.create'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.create') }} - {{ __('messages.account_transfers') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('account-transfers.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">{{ __('messages.date') }} *</label><input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required></div>
            </div>
            @yield('form-fields')
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save') }}</button> <a href="{{ route('account-transfers.index') }}" class="btn btn-secondary btn-sm">{{ __('messages.cancel') }}</a></div>
        </form>
    </div>
</div>
@endsection
