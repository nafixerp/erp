@extends('layouts.app')
@section('title', $account->name)
@section('page-title', 'Account: ' . $account->name)

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Name:</th><td>{{ $account->name }}</td></tr>
                    <tr><th>Alias:</th><td>{{ $account->alias ?? '-' }}</td></tr>
                    <tr><th>Group:</th><td>{{ $account->group->name ?? '-' }}</td></tr>
                    <tr><th>BS Group:</th><td>{{ $account->group->bsGroup->name ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th>Opening Balance:</th><td>{{ number_format($account->opening_balance, 2) }} {{ $account->opening_type }}</td></tr>
                    <tr><th>Current Balance:</th><td class="fw-bold fs-5">{{ number_format($account->current_balance, 2) }} {{ $account->balance_type }}</td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-{{ $account->active ? 'success' : 'danger' }}">{{ $account->active ? 'Active' : 'Inactive' }}</span></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('accounts.ledger', $account) }}" class="btn btn-info"><i class="bi bi-book"></i> View Ledger</a>
<a href="{{ route('accounts.edit', $account) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
<a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary">Back</a>
@endsection
