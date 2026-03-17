@extends('layouts.app')
@section('title', __('messages.pdc_detail'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">{{ __('messages.cheque') }}: {{ $pdc->cheque_no }}</h5><span class="badge bg-{{ $pdc->status=='cleared'?'success':($pdc->status=='bounced'?'danger':'warning') }}">{{ $pdc->status }}</span></div>
    <div class="card-body">
        <table class="table table-sm"><tr><th>{{ __('messages.type') }}</th><td>{{ ucfirst($pdc->type) }}</td></tr><tr><th>{{ __('messages.client') }}</th><td>{{ $pdc->client->name }}</td></tr><tr><th>{{ __('messages.cheque_date') }}</th><td>{{ $pdc->cheque_date->format('d/m/Y') }}</td></tr><tr><th>{{ __('messages.amount') }}</th><td class="fw-bold">{{ number_format($pdc->amount, 2) }}</td></tr><tr><th>{{ __('messages.bank') }}</th><td>{{ $pdc->bank_name ?? '-' }}</td></tr></table>
        @if($pdc->status === 'pending')
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('pdc.clear', $pdc) }}">@csrf<button class="btn btn-sm btn-success">{{ __('messages.mark_cleared') }}</button></form>
            <form method="POST" action="{{ route('pdc.bounce', $pdc) }}">@csrf<button class="btn btn-sm btn-danger">{{ __('messages.mark_bounced') }}</button></form>
        </div>
        @endif
    </div>
</div>
@endsection
