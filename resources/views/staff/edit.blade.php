@extends('layouts.app')
@section('title', 'Edit Staff')
@section('page-title', 'Edit Staff: ' . $staffMember->name)

@section('content')
<div class="card">
    <div class="card-header">Edit Staff Member</div>
    <div class="card-body">
        <form method="POST" action="{{ route('staff.update', $staffMember) }}">
            @csrf @method('PUT')
            <h6 class="text-muted mb-3">Personal Details</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $staffMember->name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control" value="{{ old('department', $staffMember->department) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" value="{{ old('designation', $staffMember->designation) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $staffMember->phone) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $staffMember->email) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $staffMember->address) }}</textarea>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Salary</label>
                    <input type="number" name="salary" class="form-control" step="0.01" value="{{ old('salary', $staffMember->salary) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Join Date</label>
                    <input type="date" name="join_date" class="form-control" value="{{ old('join_date', $staffMember->join_date?->format('Y-m-d')) }}">
                </div>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Bank Details</h6>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Account No</label>
                    <input type="text" name="bank_account_no" class="form-control" value="{{ old('bank_account_no', $staffMember->bank_account_no) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">IFSC Code</label>
                    <input type="text" name="bank_ifsc" class="form-control" value="{{ old('bank_ifsc', $staffMember->bank_ifsc) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $staffMember->bank_name) }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="activeCheck" {{ old('active', $staffMember->active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activeCheck">Active</label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update Staff</button>
                <a href="{{ route('staff.show', $staffMember) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
