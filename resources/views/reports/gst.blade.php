@extends('layouts.app')
@section('title', 'GST Report')
@section('page-title', 'GST Summary Report')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}"></div>
            <div class="col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">Generate</button></div>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead><tr><th></th><th class="text-end">Taxable Amount</th><th class="text-end">SGST</th><th class="text-end">CGST</th><th class="text-end">IGST</th><th class="text-end">Total Tax</th></tr></thead>
            <tbody>
                <tr>
                    <td class="fw-bold">Output Tax (Sales)</td>
                    <td class="amount">{{ number_format($salesTax->taxable ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($salesTax->sgst ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($salesTax->cgst ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($salesTax->igst ?? 0, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format(($salesTax->sgst ?? 0) + ($salesTax->cgst ?? 0) + ($salesTax->igst ?? 0), 2) }}</td>
                </tr>
                <tr>
                    <td class="fw-bold">Input Tax (Purchases)</td>
                    <td class="amount">{{ number_format($purchaseTax->taxable ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($purchaseTax->sgst ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($purchaseTax->cgst ?? 0, 2) }}</td>
                    <td class="amount">{{ number_format($purchaseTax->igst ?? 0, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format(($purchaseTax->sgst ?? 0) + ($purchaseTax->cgst ?? 0) + ($purchaseTax->igst ?? 0), 2) }}</td>
                </tr>
                @php
                    $netSgst = ($salesTax->sgst ?? 0) - ($purchaseTax->sgst ?? 0);
                    $netCgst = ($salesTax->cgst ?? 0) - ($purchaseTax->cgst ?? 0);
                    $netIgst = ($salesTax->igst ?? 0) - ($purchaseTax->igst ?? 0);
                @endphp
                <tr class="fw-bold table-warning">
                    <td>Net Tax Liability</td>
                    <td></td>
                    <td class="amount {{ $netSgst >= 0 ? 'text-danger' : 'text-success' }}">{{ number_format($netSgst, 2) }}</td>
                    <td class="amount {{ $netCgst >= 0 ? 'text-danger' : 'text-success' }}">{{ number_format($netCgst, 2) }}</td>
                    <td class="amount {{ $netIgst >= 0 ? 'text-danger' : 'text-success' }}">{{ number_format($netIgst, 2) }}</td>
                    <td class="amount {{ ($netSgst + $netCgst + $netIgst) >= 0 ? 'text-danger' : 'text-success' }}">{{ number_format($netSgst + $netCgst + $netIgst, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
