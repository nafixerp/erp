@extends('layouts.app')
@section('title', __('Edit Expense'))
@section('page-title', __('Edit Expense') . ': ' . $expense->expense_no)

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('expenses.update', $expense) }}">
            @csrf @method('PUT')
            <div class="row g-3 mb-3">
                <div class="col-md-2">
                    <label class="form-label">{{ __('Date') }}</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Expense No') }}</label>
                    <input type="text" name="expense_no" class="form-control form-control-sm" value="{{ old('expense_no', $expense->expense_no) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Category') }}</label>
                    <select name="category_id" class="form-select form-select-sm" required>
                        <option value="">{{ __('Select Category') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Paid To') }}</label>
                    <input type="text" name="paid_to" class="form-control form-control-sm" value="{{ old('paid_to', $expense->paid_to) }}">
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-2">
                    <label class="form-label">{{ __('Amount') }}</label>
                    <input type="number" name="amount" class="form-control form-control-sm" step="0.01" min="0.01" value="{{ old('amount', $expense->amount) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Tax Amount') }}</label>
                    <input type="number" name="tax_amount" class="form-control form-control-sm" step="0.01" value="{{ old('tax_amount', $expense->tax_amount) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Payment Mode') }}</label>
                    <select name="payment_mode" class="form-select form-select-sm">
                        <option value="cash" {{ old('payment_mode', $expense->payment_mode) === 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                        <option value="bank" {{ old('payment_mode', $expense->payment_mode) === 'bank' ? 'selected' : '' }}>{{ __('Bank') }}</option>
                        <option value="credit" {{ old('payment_mode', $expense->payment_mode) === 'credit' ? 'selected' : '' }}>{{ __('Credit') }}</option>
                    </select>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Description') }}</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3">{{ old('description', $expense->description) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ __('Update Expense') }}</button>
                <a href="{{ route('expenses.show', $expense) }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
