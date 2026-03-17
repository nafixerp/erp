@extends('layouts.app')
@section('title', 'Payroll Slip')
@section('page-title', 'Payroll Slip')

@section('content')
<div class="card" id="payroll-slip">
    {{-- Header --}}
    <div class="card-header text-center">
        <h4 class="mb-1">{{ config('app.name', 'Company Name') }}</h4>
        <h5 class="text-muted mb-0">Salary Slip</h5>
        <small class="text-muted">{{ date('F', mktime(0, 0, 0, $payroll->month, 1)) }} {{ $payroll->year }}</small>
    </div>

    <div class="card-body">
        {{-- Staff Details --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th style="width: 140px;">Staff Name</th><td>{{ $payroll->staff->name ?? '-' }}</td></tr>
                    <tr><th>Department</th><td>{{ $payroll->staff->department ?? '-' }}</td></tr>
                    <tr><th>Designation</th><td>{{ $payroll->staff->designation ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th style="width: 140px;">Working Days</th><td>{{ $payroll->working_days ?? '-' }}</td></tr>
                    <tr><th>Present Days</th><td>{{ $payroll->present_days ?? '-' }}</td></tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @php $statusColors = ['draft' => 'warning', 'approved' => 'info', 'paid' => 'success']; @endphp
                            <span class="badge bg-{{ $statusColors[$payroll->status] ?? 'secondary' }}">{{ ucfirst($payroll->status) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Earnings & Deductions --}}
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-hover">
                    <thead class="table-success">
                        <tr><th colspan="2">Earnings</th></tr>
                    </thead>
                    <tbody>
                        @php $totalEarnings = 0; @endphp
                        @forelse($payroll->earnings ?? [] as $item)
                        <tr>
                            <td>{{ $item->component->name ?? $item->name ?? '-' }}</td>
                            <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                        </tr>
                        @php $totalEarnings += $item->amount; @endphp
                        @empty
                        <tr><td colspan="2" class="text-muted text-center">No earnings</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total Earnings</td>
                            <td class="text-end">{{ number_format($payroll->total_earnings ?? $totalEarnings, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-hover">
                    <thead class="table-danger">
                        <tr><th colspan="2">Deductions</th></tr>
                    </thead>
                    <tbody>
                        @php $totalDeductions = 0; @endphp
                        @forelse($payroll->deductions ?? [] as $item)
                        <tr>
                            <td>{{ $item->component->name ?? $item->name ?? '-' }}</td>
                            <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                        </tr>
                        @php $totalDeductions += $item->amount; @endphp
                        @empty
                        <tr><td colspan="2" class="text-muted text-center">No deductions</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total Deductions</td>
                            <td class="text-end">{{ number_format($payroll->total_deductions ?? $totalDeductions, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Net Salary --}}
        <div class="row mt-3">
            <div class="col-12">
                <div class="alert alert-primary text-center fs-5 fw-bold mb-0">
                    Net Salary: {{ number_format($payroll->net_salary, 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Action Buttons --}}
<div class="mt-3 d-flex gap-2">
    @if($payroll->status === 'draft')
    <form method="POST" action="{{ route('payroll.approve', $payroll) }}">
        @csrf
        <button type="submit" class="btn btn-info" onclick="return confirm('Approve this payroll?')">
            <i class="bi bi-check-circle"></i> Approve
        </button>
    </form>
    @endif

    @if($payroll->status === 'approved')
    <form method="POST" action="{{ route('payroll.mark-paid', $payroll) }}">
        @csrf
        <button type="submit" class="btn btn-success" onclick="return confirm('Mark this payroll as paid?')">
            <i class="bi bi-cash-stack"></i> Mark Paid
        </button>
    </form>
    @endif

    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
        <i class="bi bi-printer"></i> Print
    </button>

    <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@push('styles')
<style>
    @media print {
        .btn, form button, nav, .sidebar, .navbar { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush
@endsection
