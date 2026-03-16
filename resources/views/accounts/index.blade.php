@extends('layouts.app')
@section('title', 'Chart of Accounts')
@section('page-title', 'Chart of Accounts')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Accounts</span>
        <a href="{{ route('accounts.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Account</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="group_id" class="form-select form-select-sm">
                    <option value="">All Groups</option>
                    @foreach($groups as $g)
                        <option value="{{ $g->id }}" {{ request('group_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">Filter</button>
            </div>
        </form>

        <table class="table table-sm table-hover">
            <thead><tr><th>Account Name</th><th>Group</th><th>BS Group</th><th class="text-end">Balance</th><th>Type</th><th></th></tr></thead>
            <tbody>
                @forelse($accounts as $account)
                <tr>
                    <td><a href="{{ route('accounts.ledger', $account) }}">{{ $account->name }}</a></td>
                    <td>{{ $account->group->name ?? '-' }}</td>
                    <td>{{ $account->group->bsGroup->name ?? '-' }}</td>
                    <td class="amount">{{ number_format($account->current_balance, 2) }}</td>
                    <td>{{ $account->balance_type }}</td>
                    <td>
                        <a href="{{ route('accounts.ledger', $account) }}" class="btn btn-sm btn-outline-info" title="Ledger"><i class="bi bi-book"></i></a>
                        <a href="{{ route('accounts.edit', $account) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No accounts found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $accounts->withQueryString()->links() }}
    </div>
</div>
@endsection
