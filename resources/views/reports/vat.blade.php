@extends('layouts.app')
@section('title', 'Tax / VAT Report')
@section('page-title', 'Tax / VAT Report')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Generate</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center bg-success text-white">
            <div class="small">Output Tax (Sales)</div>
            <div class="fs-4 fw-bold">{{ number_format($outputTax, 2) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center bg-danger text-white">
            <div class="small">Input Tax (Purchases)</div>
            <div class="fs-4 fw-bold">{{ number_format($inputTax, 2) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center {{ $netPayable >= 0 ? 'bg-warning' : 'bg-info text-white' }}">
            <div class="small">Net {{ $netPayable >= 0 ? 'Payable' : 'Refundable' }}</div>
            <div class="fs-4 fw-bold">{{ number_format(abs($netPayable), 2) }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Output Tax (Sales)</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><td>Number of Invoices</td><td class="text-end fw-bold">{{ $salesTax->count ?? 0 }}</td></tr>
                        <tr><td>Taxable Amount</td><td class="amount">{{ number_format($salesTax->taxable ?? 0, 2) }}</td></tr>
                        <tr><td>SGST</td><td class="amount">{{ number_format($salesTax->sgst ?? 0, 2) }}</td></tr>
                        <tr><td>CGST</td><td class="amount">{{ number_format($salesTax->cgst ?? 0, 2) }}</td></tr>
                        <tr><td>IGST</td><td class="amount">{{ number_format($salesTax->igst ?? 0, 2) }}</td></tr>
                        <tr class="table-success fw-bold"><td>Total Tax</td><td class="amount">{{ number_format($outputTax, 2) }}</td></tr>
                        <tr><td>Total Invoice Amount</td><td class="amount fw-bold">{{ number_format($salesTax->total ?? 0, 2) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Input Tax (Purchases)</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><td>Number of Invoices</td><td class="text-end fw-bold">{{ $purchaseTax->count ?? 0 }}</td></tr>
                        <tr><td>Taxable Amount</td><td class="amount">{{ number_format($purchaseTax->taxable ?? 0, 2) }}</td></tr>
                        <tr><td>SGST</td><td class="amount">{{ number_format($purchaseTax->sgst ?? 0, 2) }}</td></tr>
                        <tr><td>CGST</td><td class="amount">{{ number_format($purchaseTax->cgst ?? 0, 2) }}</td></tr>
                        <tr><td>IGST</td><td class="amount">{{ number_format($purchaseTax->igst ?? 0, 2) }}</td></tr>
                        <tr class="table-danger fw-bold"><td>Total Tax</td><td class="amount">{{ number_format($inputTax, 2) }}</td></tr>
                        <tr><td>Total Invoice Amount</td><td class="amount fw-bold">{{ number_format($purchaseTax->total ?? 0, 2) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
