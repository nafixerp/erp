@extends('layouts.app')
@section('title', 'Item Wise Report')
@section('page-title', 'Item Wise ' . ucfirst($type) . ' Report')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <a href="{{ route('reports.item_wise', ['type' => 'sales', 'from_date' => $fromDate, 'to_date' => $toDate]) }}" class="btn btn-sm {{ $type === 'sales' ? 'btn-primary' : 'btn-outline-primary' }}">Sales</a>
                <a href="{{ route('reports.item_wise', ['type' => 'purchases', 'from_date' => $fromDate, 'to_date' => $toDate]) }}" class="btn btn-sm {{ $type === 'purchases' ? 'btn-primary' : 'btn-outline-primary' }}">Purchases</a>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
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
                    <th>#</th>
                    <th>Item Name</th>
                    <th>Code</th>
                    <th class="text-end">Quantity</th>
                    <th class="text-end">Taxable Amount</th>
                    <th class="text-end">Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @php $totalQty = 0; $totalTaxable = 0; $totalAmount = 0; @endphp
                @forelse($items as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->item->name ?? 'N/A' }}</td>
                    <td>{{ $row->item->code ?? '-' }}</td>
                    <td class="text-end">{{ number_format($row->total_qty, 2) }}</td>
                    <td class="amount">{{ number_format($row->total_taxable, 2) }}</td>
                    <td class="amount fw-bold">{{ number_format($row->total_amount, 2) }}</td>
                </tr>
                @php
                    $totalQty += $row->total_qty;
                    $totalTaxable += $row->total_taxable;
                    $totalAmount += $row->total_amount;
                @endphp
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No records found</td></tr>
                @endforelse
            </tbody>
            @if($items->count() > 0)
            <tfoot>
                <tr class="fw-bold table-warning">
                    <td colspan="3">Total</td>
                    <td class="text-end">{{ number_format($totalQty, 2) }}</td>
                    <td class="amount">{{ number_format($totalTaxable, 2) }}</td>
                    <td class="amount">{{ number_format($totalAmount, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
