@extends('layouts.app')
@section('title', 'Company Settings')
@section('page-title', 'Company Settings')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('company.update') }}">
            @csrf @method('PUT')
            <h6>Company Information</h6>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Company Name *</label><input type="text" name="name" class="form-control" value="{{ $company->name }}" required></div>
                <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $company->email }}"></div>
                <div class="col-md-2"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ $company->phone }}"></div>
                <div class="col-md-2"><label class="form-label">Mobile</label><input type="text" name="mobile" class="form-control" value="{{ $company->mobile }}"></div>
            </div>

            <hr>
            <h6>Address</h6>
            <div class="row g-3">
                <div class="col-md-4"><input type="text" name="address1" class="form-control form-control-sm" value="{{ $company->address1 }}" placeholder="Address Line 1"></div>
                <div class="col-md-4"><input type="text" name="address2" class="form-control form-control-sm" value="{{ $company->address2 }}" placeholder="Address Line 2"></div>
                <div class="col-md-3"><input type="text" name="city" class="form-control form-control-sm" value="{{ $company->city }}" placeholder="City"></div>
                <div class="col-md-3"><input type="text" name="state" class="form-control form-control-sm" value="{{ $company->state }}" placeholder="State"></div>
                <div class="col-md-2"><input type="text" name="pincode" class="form-control form-control-sm" value="{{ $company->pincode }}" placeholder="Pincode"></div>
                <div class="col-md-2"><input type="text" name="statecode" class="form-control form-control-sm" value="{{ $company->statecode }}" placeholder="State Code"></div>
            </div>

            <hr>
            <h6>Tax & Legal</h6>
            <div class="row g-3">
                <div class="col-md-2"><label class="form-label">GSTIN</label><input type="text" name="gstin" class="form-control form-control-sm" value="{{ $company->gstin }}"></div>
                <div class="col-md-2"><label class="form-label">PAN</label><input type="text" name="pan" class="form-control form-control-sm" value="{{ $company->pan }}"></div>
                <div class="col-md-2"><label class="form-label">CIN</label><input type="text" name="cin" class="form-control form-control-sm" value="{{ $company->cin }}"></div>
                <div class="col-md-2">
                    <label class="form-label">Tax Type</label>
                    <select name="taxtype" class="form-select form-select-sm">
                        <option value="GST" {{ $company->taxtype === 'GST' ? 'selected' : '' }}>GST</option>
                        <option value="VAT" {{ $company->taxtype === 'VAT' ? 'selected' : '' }}>VAT</option>
                    </select>
                </div>
                <div class="col-md-2"><label class="form-label">TCS %</label><input type="number" name="tcsperc" class="form-control form-control-sm" step="0.01" value="{{ $company->tcsperc }}"></div>
            </div>

            <hr>
            <h6>Bank Details</h6>
            <div class="row g-3">
                <div class="col-md-3"><input type="text" name="bankname" class="form-control form-control-sm" value="{{ $company->bankname }}" placeholder="Bank Name"></div>
                <div class="col-md-3"><input type="text" name="bankacno" class="form-control form-control-sm" value="{{ $company->bankacno }}" placeholder="Account No"></div>
                <div class="col-md-2"><input type="text" name="bankifsc" class="form-control form-control-sm" value="{{ $company->bankifsc }}" placeholder="IFSC"></div>
                <div class="col-md-3"><input type="text" name="bankbranch" class="form-control form-control-sm" value="{{ $company->bankbranch }}" placeholder="Branch"></div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
