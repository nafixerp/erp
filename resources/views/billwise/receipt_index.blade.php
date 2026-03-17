@extends('layouts.app')
@section('title', __('messages.billwise_receipts'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">{{ __('messages.billwise_receipts') }}</h5><a href="{{ route('billwise-receipts.create') }}" class="btn btn-sm btn-primary">+ {{ __('messages.add_new') }}</a></div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.receipt_no') }}</th><th>{{ __('messages.client') }}</th><th class="text-end">{{ __('messages.amount') }}</th><th></th></tr></thead>
            <tbody>@forelse($entries as $e)<tr><td>{{ $e->date->format('d/m/Y') }}</td><td>{{ $e->receipt_no }}</td><td>{{ $e->client->name }}</td><td class="text-end">{{ number_format($e->total_amount, 2) }}</td><td><a href="{{ route('billwise-receipts.show', $e) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view') }}</a></td></tr>@empty<tr><td colspan="5" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>@endforelse</tbody>
        </table>
        {{ $entries->withQueryString()->links() }}
    </div>
</div>
@endsection
