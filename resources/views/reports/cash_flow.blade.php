@extends('layouts.app')
@section('title', 'Cash Flow Report')
@section('page-title', 'Cash Flow Report')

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
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="text-muted small">Collections</div>
            <div class="fs-4 fw-bold text-success">{{ number_format($collections, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="text-muted small">Payments</div>
            <div class="fs-4 fw-bold text-danger">{{ number_format($payments, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="text-muted small">Expenses</div>
            <div class="fs-4 fw-bold text-warning">{{ number_format($expenses, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div class="text-muted small">Net Cash Flow</div>
            @php $netFlow = $collections - $payments - $expenses; @endphp
            <div class="fs-4 fw-bold {{ $netFlow >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($netFlow, 2) }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-bold">Daily Cash Flow</div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th class="text-end">Inflow (Dr)</th>
                    <th class="text-end">Outflow (Cr)</th>
                    <th class="text-end">Net</th>
                </tr>
            </thead>
            <tbody>
                @php $totalIn = 0; $totalOut = 0; @endphp
                @forelse($dailyFlow as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y') }}</td>
                    <td class="amount text-success">{{ number_format($day->inflow, 2) }}</td>
                    <td class="amount text-danger">{{ number_format($day->outflow, 2) }}</td>
                    <td class="amount fw-bold {{ ($day->inflow - $day->outflow) >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($day->inflow - $day->outflow, 2) }}
                    </td>
                </tr>
                @php $totalIn += $day->inflow; $totalOut += $day->outflow; @endphp
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No journal entries found for this period</td></tr>
                @endforelse
            </tbody>
            @if($dailyFlow->count() > 0)
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td>Total</td>
                    <td class="amount">{{ number_format($totalIn, 2) }}</td>
                    <td class="amount">{{ number_format($totalOut, 2) }}</td>
                    <td class="amount">{{ number_format($totalIn - $totalOut, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
