@extends('layouts.app')
@section('title', 'Outstanding Report')
@section('page-title', ucfirst($type) . ' Outstanding')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('reports.outstanding', ['type' => 'receivable']) }}" class="btn btn-sm {{ $type === 'receivable' ? 'btn-primary' : 'btn-outline-primary' }}">Receivables</a>
        <a href="{{ route('reports.outstanding', ['type' => 'payable']) }}" class="btn btn-sm {{ $type === 'payable' ? 'btn-primary' : 'btn-outline-primary' }}">Payables</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Client</th><th>City</th><th>Phone</th><th class="text-end">Balance</th><th>Type</th><th></th></tr></thead>
            <tbody>
                @php $total = 0; @endphp
                @forelse($clients as $client)
                <tr>
                    <td><a href="{{ route('clients.show', $client) }}">{{ $client->name }}</a></td>
                    <td>{{ $client->city }}</td>
                    <td>{{ $client->mobile ?: $client->phone }}</td>
                    <td class="amount fw-bold">{{ number_format($client->account->current_balance, 2) }}</td>
                    <td>{{ $client->account->balance_type }}</td>
                    <td><a href="{{ route('accounts.ledger', $client->account) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-book"></i></a></td>
                </tr>
                @php $total += $client->account->current_balance; @endphp
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No outstanding records</td></tr>
                @endforelse
            </tbody>
            <tfoot><tr class="fw-bold table-warning"><td colspan="3">Total</td><td class="amount">{{ number_format($total, 2) }}</td><td colspan="2"></td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
