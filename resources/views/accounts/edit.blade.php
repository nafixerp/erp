@extends('layouts.app')
@section('title', 'Edit Account')
@section('page-title', 'Edit Account: ' . $account->name)

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('accounts.update', $account) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Account Name</label>
                <input type="text" name="name" class="form-control" value="{{ $account->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alias</label>
                <input type="text" name="alias" class="form-control" value="{{ $account->alias }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Group</label>
                <select name="group_id" class="form-select" required>
                    @foreach($groups as $g)
                        <option value="{{ $g->id }}" {{ $account->group_id == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">Opening Balance</label>
                    <input type="number" name="opening_balance" class="form-control" step="0.01" value="{{ $account->opening_balance }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type</label>
                    <select name="opening_type" class="form-select">
                        <option value="Dr" {{ $account->opening_type === 'Dr' ? 'selected' : '' }}>Debit</option>
                        <option value="Cr" {{ $account->opening_type === 'Cr' ? 'selected' : '' }}>Credit</option>
                    </select>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="hidden" name="active" value="0">
                <input type="checkbox" name="active" value="1" class="form-check-input" {{ $account->active ? 'checked' : '' }}>
                <label class="form-check-label">Active</label>
            </div>
            <button type="submit" class="btn btn-primary">Update Account</button>
            <a href="{{ route('accounts.show', $account) }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
