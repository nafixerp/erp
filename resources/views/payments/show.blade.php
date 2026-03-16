@extends('layouts.app')
@section('title', 'Payment ' . $payment->payment_no)
@section('page-title', 'Payment: ' . $payment->payment_no)

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <table class="table table-sm table-borderless">
            <tr><th>Payment No:</th><td>{{ $payment->payment_no }}</td></tr>
            <tr><th>Date:</th><td>{{ $payment->date->format('d/m/Y') }}</td></tr>
            <tr><th>Vendor:</th><td><a href="{{ route('clients.show', $payment->client) }}">{{ $payment->client->name }}</a></td></tr>
            <tr><th>Mode:</th><td>{{ ucfirst($payment->payment_mode) }}</td></tr>
            <tr><th>Amount:</th><td class="fw-bold fs-5">{{ number_format($payment->amount, 2) }}</td></tr>
            <tr><th>Narration:</th><td>{{ $payment->narration ?? '-' }}</td></tr>
        </table>
    </div>
</div>
<a href="{{ route('payments.index') }}" class="btn btn-outline-secondary mt-2">Back</a>
@endsection
