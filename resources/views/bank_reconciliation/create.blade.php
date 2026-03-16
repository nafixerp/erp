@extends('layouts.app')
@section('title', 'New Bank Reconciliation')
@section('page-title', 'Create Bank Reconciliation')

@section('content')
<form method="POST" action="{{ route('bank-reconciliation.store') }}">
    @csrf
    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Bank Account <span class="text-danger">*</span></label>
                    <select name="account_id" class="form-select form-select-sm select2" required>
                        <option value="">Select Account</option>
                        @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statement Date <span class="text-danger">*</span></label>
                    <input type="date" name="statement_date" class="form-control form-control-sm" required value="{{ old('statement_date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statement Balance <span class="text-danger">*</span></label>
                    <input type="number" name="statement_balance" class="form-control form-control-sm" required step="0.01" value="{{ old('statement_balance') }}" placeholder="0.00">
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Create Reconciliation</button>
        <a href="{{ route('bank-reconciliation.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
