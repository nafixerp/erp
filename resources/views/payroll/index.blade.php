@extends('layouts.app')
@section('title', 'Payroll')
@section('page-title', 'Payroll')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('payroll.index') }}" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Month</label>
                <select name="month" class="form-select form-select-sm">
                    <option value="">All</option>
                    @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Year</label>
                <select name="year" class="form-select form-select-sm">
                    <option value="">All</option>
                    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('payroll.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Payroll Records</span>
        <a href="{{ route('payroll.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Payroll</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead>
                <tr>
                    <th>Month/Year</th>
                    <th>Staff Name</th>
                    <th class="text-end">Basic Salary</th>
                    <th class="text-end">Earnings</th>
                    <th class="text-end">Deductions</th>
                    <th class="text-end">Net Salary</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $payroll)
                <tr>
                    <td>{{ date('F', mktime(0, 0, 0, $payroll->month, 1)) }} {{ $payroll->year }}</td>
                    <td>{{ $payroll->staff->name ?? '-' }}</td>
                    <td class="text-end">{{ number_format($payroll->basic_salary, 2) }}</td>
                    <td class="text-end">{{ number_format($payroll->total_earnings, 2) }}</td>
                    <td class="text-end">{{ number_format($payroll->total_deductions, 2) }}</td>
                    <td class="text-end fw-bold">{{ number_format($payroll->net_salary, 2) }}</td>
                    <td>
                        @php
                            $statusColors = ['draft' => 'warning', 'approved' => 'info', 'paid' => 'success'];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$payroll->status] ?? 'secondary' }}">{{ ucfirst($payroll->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('payroll.show', $payroll) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No payroll records found</td></tr>
                @endforelse
            </tbody>
        </table>

        @if(method_exists($payrolls, 'links'))
            {{ $payrolls->withQueryString()->links() }}
        @endif
    </div>
</div>
@endsection
