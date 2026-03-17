@extends('layouts.app')
@section('title', 'Budget Details')
@section('page-title', 'Budget: ' . $budget->name)

@section('content')
{{-- Budget Header --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <small class="text-muted">Budget Name</small>
                <div class="fw-bold">{{ $budget->name }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Financial Year</small>
                <div class="fw-bold">{{ $budget->financialYear->name ?? $budget->financial_year ?? '-' }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Start Date</small>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($budget->start_date)->format('d M Y') }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">End Date</small>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($budget->end_date)->format('d M Y') }}</div>
            </div>
            <div class="col-md-2">
                <small class="text-muted">Status</small>
                <div>
                    @php $statusColors = ['draft' => 'warning', 'active' => 'success', 'closed' => 'secondary', 'approved' => 'info']; @endphp
                    <span class="badge bg-{{ $statusColors[$budget->status] ?? 'secondary' }}">{{ ucfirst($budget->status) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Budget Lines --}}
<div class="card">
    <div class="card-header">Budget Breakdown</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th style="min-width: 200px;">Account</th>
                        @for($m = 1; $m <= 12; $m++)
                        <th class="text-end" style="min-width: 100px;">{{ date('M', mktime(0, 0, 0, $m, 1)) }}</th>
                        @endfor
                        <th class="text-end" style="min-width: 110px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $monthTotals = array_fill(1, 12, 0); $grandTotal = 0; @endphp
                    @forelse($budget->lines ?? [] as $line)
                    @php $lineTotal = 0; @endphp
                    <tr>
                        <td>{{ $line->account->name ?? '-' }}</td>
                        @for($m = 1; $m <= 12; $m++)
                        @php
                            $amt = $line->{"month_$m"} ?? 0;
                            $lineTotal += $amt;
                            $monthTotals[$m] += $amt;
                        @endphp
                        <td class="text-end">{{ number_format($amt, 2) }}</td>
                        @endfor
                        <td class="text-end fw-bold">{{ number_format($lineTotal, 2) }}</td>
                    </tr>
                    @php $grandTotal += $lineTotal; @endphp
                    @empty
                    <tr><td colspan="14" class="text-center text-muted py-4">No budget lines found</td></tr>
                    @endforelse
                </tbody>
                @if(($budget->lines ?? collect())->count() > 0)
                <tfoot>
                    <tr class="fw-bold table-light">
                        <td>Total</td>
                        @for($m = 1; $m <= 12; $m++)
                        <td class="text-end">{{ number_format($monthTotals[$m], 2) }}</td>
                        @endfor
                        <td class="text-end">{{ number_format($grandTotal, 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

{{-- Budget vs Actual (if actuals available) --}}
@if(isset($actuals) && count($actuals) > 0)
<div class="card mt-3">
    <div class="card-header">Budget vs Actual</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th style="min-width: 200px;">Account</th>
                        @for($m = 1; $m <= 12; $m++)
                        <th class="text-center" colspan="3" style="min-width: 180px;">{{ date('M', mktime(0, 0, 0, $m, 1)) }}</th>
                        @endfor
                    </tr>
                    <tr>
                        <th></th>
                        @for($m = 1; $m <= 12; $m++)
                        <th class="text-end"><small>Budget</small></th>
                        <th class="text-end"><small>Actual</small></th>
                        <th class="text-end"><small>Variance</small></th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($budget->lines ?? [] as $line)
                    <tr>
                        <td>{{ $line->account->name ?? '-' }}</td>
                        @for($m = 1; $m <= 12; $m++)
                        @php
                            $budgetAmt = $line->{"month_$m"} ?? 0;
                            $actualAmt = $actuals[$line->account_id][$m] ?? 0;
                            $variance = $budgetAmt - $actualAmt;
                        @endphp
                        <td class="text-end">{{ number_format($budgetAmt, 2) }}</td>
                        <td class="text-end">{{ number_format($actualAmt, 2) }}</td>
                        <td class="text-end {{ $variance < 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($variance, 2) }}
                        </td>
                        @endfor
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="mt-3">
    <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    <a href="{{ route('budgets.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>
@endsection
