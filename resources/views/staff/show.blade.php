@extends('layouts.app')
@section('title', $staffMember->name)
@section('page-title', 'Staff: ' . $staffMember->name)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $staffMember->name }}</span>
        <div>
            <a href="{{ route('staff.edit', $staffMember) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('staff.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#details">Details</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#attendance">Attendance</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#leaves">Leaves</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#payroll">Payroll</a>
    </li>
</ul>

<div class="tab-content">
    {{-- Details Tab --}}
    <div class="tab-pane fade show active" id="details">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Personal Information</h6>
                        <table class="table table-sm table-borderless">
                            <tr><th width="130">Name:</th><td>{{ $staffMember->name }}</td></tr>
                            <tr><th>Department:</th><td>{{ $staffMember->department ?? '-' }}</td></tr>
                            <tr><th>Designation:</th><td>{{ $staffMember->designation ?? '-' }}</td></tr>
                            <tr><th>Phone:</th><td>{{ $staffMember->phone ?? '-' }}</td></tr>
                            <tr><th>Email:</th><td>{{ $staffMember->email ?? '-' }}</td></tr>
                            <tr><th>Address:</th><td>{{ $staffMember->address ?? '-' }}</td></tr>
                            <tr><th>Join Date:</th><td>{{ $staffMember->join_date?->format('d/m/Y') ?? '-' }}</td></tr>
                            <tr><th>Salary:</th><td class="amount">{{ number_format($staffMember->salary, 2) }}</td></tr>
                            <tr><th>Status:</th><td>
                                @if($staffMember->active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Bank Details</h6>
                        <table class="table table-sm table-borderless">
                            <tr><th width="130">Account No:</th><td>{{ $staffMember->bank_account_no ?? '-' }}</td></tr>
                            <tr><th>IFSC Code:</th><td>{{ $staffMember->bank_ifsc ?? '-' }}</td></tr>
                            <tr><th>Bank Name:</th><td>{{ $staffMember->bank_name ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendance Tab --}}
    <div class="tab-pane fade" id="attendance">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendance ?? [] as $log)
                            <tr>
                                <td>{{ $log->date->format('d/m/Y') }}</td>
                                <td>{{ $log->check_in ? $log->check_in->format('h:i A') : '-' }}</td>
                                <td>{{ $log->check_out ? $log->check_out->format('h:i A') : '-' }}</td>
                                <td>{{ $log->hours ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $log->status === 'present' ? 'success' : ($log->status === 'absent' ? 'danger' : ($log->status === 'half_day' ? 'warning' : 'info')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $log->status)) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No attendance records</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Leaves Tab --}}
    <div class="tab-pane fade" id="leaves">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>From</th>
                                <th>To</th>
                                <th>Type</th>
                                <th>Days</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaves ?? [] as $leave)
                            <tr>
                                <td>{{ $leave->from_date->format('d/m/Y') }}</td>
                                <td>{{ $leave->to_date->format('d/m/Y') }}</td>
                                <td>{{ ucfirst($leave->type) }}</td>
                                <td>{{ $leave->days }}</td>
                                <td>{{ $leave->reason ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($leave->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No leave requests</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Payroll Tab --}}
    <div class="tab-pane fade" id="payroll">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Basic</th>
                                <th class="text-end">Allowances</th>
                                <th class="text-end">Deductions</th>
                                <th class="text-end">Net Pay</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payrolls ?? [] as $payroll)
                            <tr>
                                <td>{{ $payroll->month ?? '-' }}</td>
                                <td class="amount">{{ number_format($payroll->basic_salary, 2) }}</td>
                                <td class="amount">{{ number_format($payroll->total_allowances, 2) }}</td>
                                <td class="amount">{{ number_format($payroll->total_deductions, 2) }}</td>
                                <td class="amount fw-bold">{{ number_format($payroll->net_pay, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $payroll->status === 'paid' ? 'success' : ($payroll->status === 'processed' ? 'info' : 'warning') }}">
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No payroll records</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
