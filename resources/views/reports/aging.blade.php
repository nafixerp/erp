@extends('layouts.app')
@section('title', 'Aging Report')
@section('page-title', ucfirst($type) . ' Aging Report')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <a href="{{ route('reports.aging', ['type' => 'receivable', 'as_of_date' => $asOfDate]) }}" class="btn btn-sm {{ $type === 'receivable' ? 'btn-primary' : 'btn-outline-primary' }}">Receivables</a>
                <a href="{{ route('reports.aging', ['type' => 'payable', 'as_of_date' => $asOfDate]) }}" class="btn btn-sm {{ $type === 'payable' ? 'btn-primary' : 'btn-outline-primary' }}">Payables</a>
            </div>
            <div class="col-md-2">
                <input type="date" name="as_of_date" class="form-control form-control-sm" value="{{ $asOfDate }}">
            </div>
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Generate</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Client</th>
                    <th class="text-end">Current (0-30)</th>
                    <th class="text-end">31-60 Days</th>
                    <th class="text-end">61-90 Days</th>
                    <th class="text-end">91-120 Days</th>
                    <th class="text-end">120+ Days</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totCurrent = 0; $tot30 = 0; $tot60 = 0; $tot90 = 0; $totOver = 0; $totAll = 0;
                @endphp
                @forelse($aging as $row)
                <tr>
                    <td><a href="{{ route('clients.show', $row['client']) }}">{{ $row['client']->name }}</a></td>
                    <td class="amount">{{ number_format($row['current'], 2) }}</td>
                    <td class="amount">{{ number_format($row['1_30'], 2) }}</td>
                    <td class="amount">{{ number_format($row['31_60'], 2) }}</td>
                    <td class="amount">{{ number_format($row['61_90'], 2) }}</td>
                    <td class="amount {{ $row['over_90'] > 0 ? 'text-danger fw-bold' : '' }}">{{ number_format($row['over_90'], 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($row['total'], 2) }}</td>
                </tr>
                @php
                    $totCurrent += $row['current'];
                    $tot30 += $row['1_30'];
                    $tot60 += $row['31_60'];
                    $tot90 += $row['61_90'];
                    $totOver += $row['over_90'];
                    $totAll += $row['total'];
                @endphp
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No aging data found</td></tr>
                @endforelse
            </tbody>
            @if(count($aging) > 0)
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td>Total</td>
                    <td class="amount">{{ number_format($totCurrent, 2) }}</td>
                    <td class="amount">{{ number_format($tot30, 2) }}</td>
                    <td class="amount">{{ number_format($tot60, 2) }}</td>
                    <td class="amount">{{ number_format($tot90, 2) }}</td>
                    <td class="amount">{{ number_format($totOver, 2) }}</td>
                    <td class="amount">{{ number_format($totAll, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
