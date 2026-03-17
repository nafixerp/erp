@extends('layouts.app')
@section('title', 'Clients')
@section('page-title', 'Clients (Customers & Vendors)')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Clients</span>
        <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Client</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="customer" {{ request('type') === 'customer' ? 'selected' : '' }}>Customers</option>
                    <option value="vendor" {{ request('type') === 'vendor' ? 'selected' : '' }}>Vendors</option>
                    <option value="both" {{ request('type') === 'both' ? 'selected' : '' }}>Both</option>
                </select>
            </div>
            <div class="col-md-3"><input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search name, GSTIN, phone..."></div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">Filter</button>
                <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>

        <table class="table table-sm table-hover">
            <thead><tr><th>Name</th><th>Type</th><th>City</th><th>Phone</th><th>GSTIN</th><th>Group</th><th class="text-end">Balance</th><th></th></tr></thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td><a href="{{ route('clients.show', $client) }}">{{ $client->name }}</a></td>
                    <td><span class="badge bg-{{ $client->type === 'customer' ? 'primary' : ($client->type === 'vendor' ? 'warning' : 'info') }}">{{ ucfirst($client->type) }}</span></td>
                    <td>{{ $client->city }}</td>
                    <td>{{ $client->mobile ?: $client->phone }}</td>
                    <td>{{ $client->gstin }}</td>
                    <td>{{ $client->group->name ?? '-' }}</td>
                    <td class="amount">{{ $client->account ? number_format($client->account->current_balance, 2) . ' ' . $client->account->balance_type : '-' }}</td>
                    <td>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No clients found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $clients->withQueryString()->links() }}
    </div>
</div>
@endsection
