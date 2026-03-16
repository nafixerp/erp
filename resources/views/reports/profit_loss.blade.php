@extends('layouts.app')
@section('title', 'Profit & Loss')
@section('page-title', 'Profit & Loss Statement')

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
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-success">Income</h6>
                <table class="table table-sm">
                    @foreach($pnl['incomes'] as $item)
                    <tr><td>{{ $item['account']->name }}</td><td class="amount">{{ number_format($item['amount'], 2) }}</td></tr>
                    @endforeach
                    <tr class="fw-bold table-success"><td>Total Income</td><td class="amount">{{ number_format($pnl['total_income'], 2) }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-danger">Expenses</h6>
                <table class="table table-sm">
                    @foreach($pnl['expenses'] as $item)
                    <tr><td>{{ $item['account']->name }}</td><td class="amount">{{ number_format($item['amount'], 2) }}</td></tr>
                    @endforeach
                    <tr class="fw-bold table-danger"><td>Total Expenses</td><td class="amount">{{ number_format($pnl['total_expense'], 2) }}</td></tr>
                </table>
            </div>
        </div>
        <div class="text-center mt-3">
            <h4 class="{{ $pnl['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                Net {{ $pnl['net_profit'] >= 0 ? 'Profit' : 'Loss' }}: {{ number_format(abs($pnl['net_profit']), 2) }}
            </h4>
        </div>
    </div>
</div>
@endsection
