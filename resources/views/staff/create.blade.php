@extends('layouts.app')
@section('title', 'New Staff')
@section('page-title', 'Add Staff Member')

@section('content')
<div class="card">
    <div class="card-header">New Staff Member</div>
    <div class="card-body">
        <form method="POST" action="{{ route('staff.store') }}">
            @csrf
            <h6 class="text-muted mb-3">Personal Details</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control" value="{{ old('department') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" value="{{ old('designation') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Salary</label>
                    <input type="number" name="salary" class="form-control" step="0.01" value="{{ old('salary', 0) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Join Date</label>
                    <input type="date" name="join_date" class="form-control" value="{{ old('join_date', date('Y-m-d')) }}">
                </div>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Bank Details</h6>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Account No</label>
                    <input type="text" name="bank_account_no" class="form-control" value="{{ old('bank_account_no') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">IFSC Code</label>
                    <input type="text" name="bank_ifsc" class="form-control" value="{{ old('bank_ifsc') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="activeCheck" {{ old('active', 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activeCheck">Active</label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Staff</button>
                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
