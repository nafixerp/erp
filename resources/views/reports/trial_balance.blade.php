@extends('layouts.app')
@section('title', 'Trial Balance')
@section('page-title', 'Trial Balance')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-2"><label class="form-label small">As of Date</label><input type="date" name="as_of_date" class="form-control form-control-sm" value="{{ $asOfDate }}"></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-sm btn-primary">Generate</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>Account</th><th>Group</th><th class="text-end">Debit</th><th class="text-end">Credit</th><th class="text-end">Balance</th><th>Type</th></tr></thead>
            <tbody>
                @foreach($trialBalance as $tb)
                <tr>
                    <td><a href="{{ route('accounts.ledger', $tb['account']) }}">{{ $tb['account']->name }}</a></td>
                    <td>{{ $tb['account']->group->name ?? '-' }}</td>
                    <td class="amount">{{ number_format($tb['debit'], 2) }}</td>
                    <td class="amount">{{ number_format($tb['credit'], 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($tb['balance'], 2) }}</td>
                    <td>{{ $tb['balance_type'] }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td colspan="2">Total</td>
                    <td class="amount">{{ number_format($totalDebit, 2) }}</td>
                    <td class="amount">{{ number_format($totalCredit, 2) }}</td>
                    <td class="amount">{{ number_format(abs($totalDebit - $totalCredit), 2) }}</td>
                    <td>{!! abs($totalDebit - $totalCredit) < 0.01 ? '<span class="text-success">Balanced</span>' : '<span class="text-danger">Unbalanced</span>' !!}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
