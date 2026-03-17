@extends('layouts.app')
@section('title', 'Quotations')
@section('page-title', 'Quotations')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Quotations</span>
        <a href="{{ route('quotations.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Quotation</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead><tr><th>Date</th><th>Quotation No</th><th>Client</th><th class="text-end">Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($quotations as $q)
                <tr>
                    <td>{{ $q->date->format('d/m/Y') }}</td>
                    <td><a href="{{ route('quotations.show', $q) }}">{{ $q->quotation_no }}</a></td>
                    <td>{{ $q->client->name ?? '-' }}</td>
                    <td class="amount fw-bold">{{ number_format($q->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $q->status === 'accepted' ? 'success' : ($q->status === 'rejected' ? 'danger' : 'secondary') }}">{{ ucfirst($q->status) }}</span></td>
                    <td><a href="{{ route('quotations.show', $q) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No quotations found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $quotations->withQueryString()->links() }}
    </div>
</div>
@endsection
