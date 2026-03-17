@extends('layouts.app')
@section('title', $entry->receipt_no)
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ $entry->receipt_no }}</h5></div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3"><strong>{{ __('messages.date') }}:</strong> {{ $entry->date->format('d/m/Y') }}</div>
            <div class="col-md-3"><strong>{{ __('messages.client') }}:</strong> {{ $entry->client->name }}</div>
            <div class="col-md-3"><strong>{{ __('messages.mode') }}:</strong> {{ $entry->payment_mode }}</div>
            <div class="col-md-3"><strong>{{ __('messages.total') }}:</strong> {{ number_format($entry->total_amount, 2) }}</div>
        </div>
        <table class="table table-sm table-bordered">
            <thead><tr><th>{{ __('messages.bill_no') }}</th><th>{{ __('messages.bill_date') }}</th><th class="text-end">{{ __('messages.bill_amount') }}</th><th class="text-end">{{ __('messages.allocated') }}</th></tr></thead>
            <tbody>@foreach($entry->allocations as $a)<tr><td>{{ $a->bill_no }}</td><td>{{ $a->bill_date->format('d/m/Y') }}</td><td class="text-end">{{ number_format($a->bill_amount, 2) }}</td><td class="text-end">{{ number_format($a->allocated_amount, 2) }}</td></tr>@endforeach</tbody>
        </table>
    </div>
</div>
@endsection
