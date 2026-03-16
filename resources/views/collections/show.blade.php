@extends('layouts.app')
@section('title', 'Receipt ' . $collection->receipt_no)
@section('page-title', 'Receipt: ' . $collection->receipt_no)

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <table class="table table-sm table-borderless">
            <tr><th>Receipt No:</th><td>{{ $collection->receipt_no }}</td></tr>
            <tr><th>Date:</th><td>{{ $collection->date->format('d/m/Y') }}</td></tr>
            <tr><th>Client:</th><td><a href="{{ route('clients.show', $collection->client) }}">{{ $collection->client->name }}</a></td></tr>
            <tr><th>Mode:</th><td>{{ ucfirst($collection->payment_mode) }}</td></tr>
            <tr><th>Amount:</th><td class="fw-bold fs-5">{{ number_format($collection->amount, 2) }}</td></tr>
            @if($collection->discount > 0)<tr><th>Discount:</th><td>{{ number_format($collection->discount, 2) }}</td></tr>@endif
            @if($collection->cheque_no)<tr><th>Cheque:</th><td>{{ $collection->cheque_no }} ({{ $collection->cheque_date?->format('d/m/Y') }})</td></tr>@endif
            <tr><th>Narration:</th><td>{{ $collection->narration ?? '-' }}</td></tr>
        </table>
    </div>
</div>
<a href="{{ route('collections.index') }}" class="btn btn-outline-secondary mt-2">Back</a>
@endsection
