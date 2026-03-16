@extends('layouts.app')
@section('title', __('Expense') . ' ' . $expense->expense_no)
@section('page-title', __('Expense') . ': ' . $expense->expense_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>{{ __('Expense Details') }}</span>
        <div>
            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> {{ __('Edit') }}</a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> {{ __('Print') }}</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Expense No') }}:</th><td>{{ $expense->expense_no }}</td></tr>
                    <tr><th>{{ __('Date') }}:</th><td>{{ $expense->date->format('d/m/Y') }}</td></tr>
                    <tr><th>{{ __('Category') }}:</th><td>{{ $expense->category->name ?? '-' }}</td></tr>
                    <tr><th>{{ __('Status') }}:</th><td><span class="badge bg-{{ $expense->status === 'approved' ? 'success' : ($expense->status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($expense->status) }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Paid To') }}:</th><td>{{ $expense->paid_to ?? '-' }}</td></tr>
                    <tr><th>{{ __('Payment Mode') }}:</th><td>{{ ucfirst($expense->payment_mode) }}</td></tr>
                    <tr><th>{{ __('Amount') }}:</th><td class="amount fw-bold">{{ number_format($expense->amount, 2) }}</td></tr>
                    <tr><th>{{ __('Tax Amount') }}:</th><td class="amount">{{ number_format($expense->tax_amount, 2) }}</td></tr>
                    <tr class="fw-bold fs-5"><th>{{ __('Total') }}:</th><td class="amount">{{ number_format($expense->amount + $expense->tax_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>

        @if($expense->description)
            <p class="text-muted"><strong>{{ __('Description') }}:</strong> {{ $expense->description }}</p>
        @endif
    </div>
</div>

<a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back to Expenses') }}</a>
@endsection
