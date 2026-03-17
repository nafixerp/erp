@extends('layouts.app')
@section('title', 'New Payment')
@section('page-title', 'Record Payment')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Date</label><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                <div class="col-md-4"><label class="form-label">Payment No</label><input type="text" name="payment_no" class="form-control" value="{{ $nextNo }}"></div>
                <div class="col-md-4">
                    <label class="form-label">Mode</label>
                    <select name="payment_mode" class="form-select" required>
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="upi">UPI</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Vendor</label>
                    <select name="client_id" class="form-select select2" required>
                        <option value="">Select Vendor</option>
                        @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Amount</label><input type="number" name="amount" class="form-control" step="0.01" min="0.01" required></div>
                <div class="col-md-4"><label class="form-label">Discount</label><input type="number" name="discount" class="form-control" step="0.01" value="0"></div>
                <div class="col-md-4">
                    <label class="form-label">Bank Account</label>
                    <select name="account_id" class="form-select">
                        <option value="">Auto</option>
                        @foreach($bankAccounts as $ba)<option value="{{ $ba->id }}">{{ $ba->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Cheque No</label><input type="text" name="cheque_no" class="form-control"></div>
                <div class="col-md-12"><label class="form-label">Narration</label><input type="text" name="narration" class="form-control"></div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Payment</button>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
