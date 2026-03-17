@extends('layouts.app')
@section('title', 'New Expense Category')
@section('page-title', 'Create Expense Category')

@section('content')
<form method="POST" action="{{ route('expense-categories.store') }}">
    @csrf
    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" required value="{{ old('name') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Linked Account</label>
                    <select name="account_id" class="form-select form-select-sm select2">
                        <option value="">None</option>
                        @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Active</label>
                    <select name="active" class="form-select form-select-sm">
                        <option value="1" {{ old('active', '1') == '1' ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('active', '1') == '0' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Save Category</button>
        <a href="{{ route('expense-categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection
