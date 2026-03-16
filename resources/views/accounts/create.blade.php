@extends('layouts.app')
@section('title', 'New Account')
@section('page-title', 'Create Account')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('accounts.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Account Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alias</label>
                <input type="text" name="alias" class="form-control" value="{{ old('alias') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Account Group</label>
                <select name="group_id" class="form-select select2" required>
                    <option value="">Select Group</option>
                    @foreach($groups as $g)
                        <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->bsGroup->name ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">Opening Balance</label>
                    <input type="number" name="opening_balance" class="form-control" step="0.01" value="{{ old('opening_balance', 0) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type</label>
                    <select name="opening_type" class="form-select">
                        <option value="Dr">Debit (Dr)</option>
                        <option value="Cr">Credit (Cr)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Create Account</button>
            <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
