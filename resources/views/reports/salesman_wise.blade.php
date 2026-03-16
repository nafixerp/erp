@extends('layouts.app')
@section('title', 'Salesman Wise Report')
@section('page-title', 'Salesman Wise Report')

@section('content')
<div class="card">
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
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Salesman</th>
                    <th>Phone</th>
                    <th class="text-end">No. of Sales</th>
                    <th class="text-end">Total Amount</th>
                    <th class="text-end">Commission %</th>
                    <th class="text-end">Commission Amount</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSales = 0; $totalAmount = 0; $totalCommission = 0; @endphp
                @forelse($salesmen as $i => $sm)
                @php
                    $salesCount = $sm->sales_count ?? 0;
                    $salesAmount = $sm->sales_sum_net_amount ?? 0;
                    $commission = $salesAmount * ($sm->commission_pct / 100);
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $sm->name }}</td>
                    <td>{{ $sm->phone ?? '-' }}</td>
                    <td class="text-end">{{ $salesCount }}</td>
                    <td class="amount">{{ number_format($salesAmount, 2) }}</td>
                    <td class="text-end">{{ $sm->commission_pct }}%</td>
                    <td class="amount">{{ number_format($commission, 2) }}</td>
                </tr>
                @php
                    $totalSales += $salesCount;
                    $totalAmount += $salesAmount;
                    $totalCommission += $commission;
                @endphp
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No salesmen found</td></tr>
                @endforelse
            </tbody>
            @if($salesmen->count() > 0)
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td colspan="3">Total</td>
                    <td class="text-end">{{ $totalSales }}</td>
                    <td class="amount">{{ number_format($totalAmount, 2) }}</td>
                    <td></td>
                    <td class="amount">{{ number_format($totalCommission, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
