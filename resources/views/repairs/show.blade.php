@extends('layouts.app')
@section('title', $repair->doc_no)
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">{{ $repair->doc_no }}</h5><span class="badge bg-{{ $repair->status=='completed'?'success':'warning' }}">{{ $repair->status }}</span></div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3"><strong>{{ __('messages.date') }}:</strong> {{ $repair->date->format('d/m/Y') }}</div>
            <div class="col-md-3"><strong>{{ __('messages.client') }}:</strong> {{ $repair->client->name }}</div>
            <div class="col-md-3"><strong>{{ __('messages.expected') }}:</strong> {{ $repair->expected_date?->format('d/m/Y') ?? '-' }}</div>
            <div class="col-md-3"><strong>{{ __('messages.total') }}:</strong> {{ number_format($repair->total_amount, 2) }}</div>
        </div>
        @if($repair->complaint)<p><strong>{{ __('messages.complaint') }}:</strong> {{ $repair->complaint }}</p>@endif
        <table class="table table-sm table-bordered">
            <thead><tr><th>{{ __('messages.part') }}</th><th>{{ __('messages.description') }}</th><th class="text-end">{{ __('messages.weight') }}</th><th class="text-end">{{ __('messages.amount') }}</th></tr></thead>
            <tbody>@foreach($repair->items as $i)<tr><td>{{ $i->part }}</td><td>{{ $i->description }}</td><td class="text-end">{{ number_format($i->weight, 3) }}</td><td class="text-end">{{ number_format($i->amount, 2) }}</td></tr>@endforeach</tbody>
            <tfoot><tr class="fw-bold"><td colspan="3">{{ __('messages.total') }}</td><td class="text-end">{{ number_format($repair->total_amount, 2) }}</td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
