@extends('layouts.app')
@section('title', __('messages.rate_update'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('messages.rate_update') }}</h5>
        <a href="{{ route('rates.history') }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.history') }}</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('rates.update') }}">
            @csrf
            <div class="row g-3">
                @foreach($rates as $key => $value)
                <div class="col-md-3">
                    <label class="form-label">{{ $key }}</label>
                    <input type="number" step="0.0001" name="rates[{{ $key }}]" value="{{ $value }}" class="form-control form-control-sm">
                </div>
                @endforeach
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary btn-sm">{{ __('messages.save') }}</button>
            </div>
        </form>
    </div>
</div>

@if($history->count())
<div class="card mt-3">
    <div class="card-header"><h6 class="mb-0">{{ __('messages.recent_changes') }}</h6></div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.time') }}</th><th>{{ __('messages.type') }}</th><th class="text-end">{{ __('messages.rate') }}</th></tr></thead>
            <tbody>
            @foreach($history as $h)
            <tr><td>{{ $h->date->format('d/m/Y') }}</td><td>{{ $h->time }}</td><td>{{ $h->rate_type }}</td><td class="text-end">{{ number_format($h->rate, 2) }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
