@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payments')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Payments</span>
        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Payment</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Payment No</th><th>Vendor</th><th>Mode</th><th class="text-end">Amount</th><th></th></tr></thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $p->date->format('d/m/Y') }}</td>
                    <td>{{ $p->payment_no }}</td>
                    <td>{{ $p->client->name ?? '-' }}</td>
                    <td>{{ ucfirst($p->payment_mode) }}</td>
                    <td class="amount fw-bold">{{ number_format($p->amount, 2) }}</td>
                    <td><a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No payments found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $payments->withQueryString()->links() }}
    </div>
</div>
@endsection
