@extends('layouts.app')
@section('title', $client->name)
@section('page-title', 'Client: ' . $client->name)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>Client Details</span>
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="120">Name:</th><td>{{ $client->name }}</td></tr>
                    <tr><th>Type:</th><td><span class="badge bg-primary">{{ ucfirst($client->type) }}</span></td></tr>
                    <tr><th>Address:</th><td>{{ implode(', ', array_filter([$client->address1, $client->address2, $client->city, $client->state])) }}</td></tr>
                    <tr><th>Phone:</th><td>{{ $client->phone }} {{ $client->mobile ? '/ ' . $client->mobile : '' }}</td></tr>
                    <tr><th>Email:</th><td>{{ $client->email }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="120">GSTIN:</th><td>{{ $client->gstin ?? '-' }}</td></tr>
                    <tr><th>PAN:</th><td>{{ $client->pan ?? '-' }}</td></tr>
                    <tr><th>Credit Limit:</th><td>{{ number_format($client->credit_limit, 2) }}</td></tr>
                    <tr><th>Group:</th><td>{{ $client->group->name ?? '-' }}</td></tr>
                    <tr><th>Balance:</th><td class="fw-bold fs-5">
                        {{ $client->account ? number_format($client->account->current_balance, 2) . ' ' . $client->account->balance_type : 'N/A' }}
                    </td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

@if($client->account)
<a href="{{ route('accounts.ledger', $client->account) }}" class="btn btn-info"><i class="bi bi-book"></i> View Ledger</a>
@endif
<a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Back</a>
@endsection
