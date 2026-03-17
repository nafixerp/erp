@extends('layouts.app')
@section('title', __('messages.details'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.details') }}</h5></div>
    <div class="card-body">
        <p>{{ __('messages.record_details_here') }}</p>
        <a href="{{ route('stock-verifications.index') }}" class="btn btn-sm btn-secondary">{{ __('messages.back') }}</a>
    </div>
</div>
@endsection
