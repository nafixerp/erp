@extends('layouts.app')
@section('title', 'New Payroll')
@section('page-title', 'Create Payroll')

@section('content')
<form method="POST" action="{{ route('payroll.store') }}">
    @csrf
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Month <span class="text-danger">*</span></label>
                    <select name="month" class="form-select form-select-sm" required>
                        <option value="">Select Month</option>
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Year <span class="text-danger">*</span></label>
                    <input type="number" name="year" class="form-control form-control-sm" required value="{{ old('year', date('Y')) }}" min="2000" max="2099">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Staff <span class="text-danger">*</span></label>
                    <select name="staff_id" class="form-select form-select-sm select2" required>
                        <option value="">Select Staff</option>
                        @foreach($staff as $member)
                        <option value="{{ $member->id }}" {{ old('staff_id') == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Working Days</label>
                    <input type="number" name="working_days" class="form-control form-control-sm" value="{{ old('working_days', 30) }}" min="0" max="31">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Present Days</label>
                    <input type="number" name="present_days" class="form-control form-control-sm" value="{{ old('present_days', 30) }}" min="0" max="31">
                </div>
            </div>
        </div>
    </div>

    {{-- Earnings --}}
    <div class="card mb-3">
        <div class="card-header bg-success bg-opacity-10">
            <strong>Earnings</strong>
        </div>
        <div class="card-body">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" class="form-check-input" id="checkAllEarnings">
                        </th>
                        <th>Component</th>
                        <th style="width: 200px;" class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($components->where('type', 'earning') as $component)
                    <tr>
                        <td>
                            <input type="checkbox" name="components[{{ $component->id }}][include]" value="1" class="form-check-input earning-check"
                                {{ old("components.{$component->id}.include", $component->default_include ?? false) ? 'checked' : '' }}>
                        </td>
                        <td>
                            {{ $component->name }}
                            <input type="hidden" name="components[{{ $component->id }}][component_id]" value="{{ $component->id }}">
                            <input type="hidden" name="components[{{ $component->id }}][type]" value="earning">
                        </td>
                        <td>
                            <input type="number" name="components[{{ $component->id }}][amount]" class="form-control form-control-sm text-end"
                                value="{{ old("components.{$component->id}.amount", $component->default_amount ?? 0) }}" step="0.01" min="0">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Deductions --}}
    <div class="card mb-3">
        <div class="card-header bg-danger bg-opacity-10">
            <strong>Deductions</strong>
        </div>
        <div class="card-body">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" class="form-check-input" id="checkAllDeductions">
                        </th>
                        <th>Component</th>
                        <th style="width: 200px;" class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($components->where('type', 'deduction') as $component)
                    <tr>
                        <td>
                            <input type="checkbox" name="components[{{ $component->id }}][include]" value="1" class="form-check-input deduction-check"
                                {{ old("components.{$component->id}.include", $component->default_include ?? false) ? 'checked' : '' }}>
                        </td>
                        <td>
                            {{ $component->name }}
                            <input type="hidden" name="components[{{ $component->id }}][component_id]" value="{{ $component->id }}">
                            <input type="hidden" name="components[{{ $component->id }}][type]" value="deduction">
                        </td>
                        <td>
                            <input type="number" name="components[{{ $component->id }}][amount]" class="form-control form-control-sm text-end"
                                value="{{ old("components.{$component->id}.amount", $component->default_amount ?? 0) }}" step="0.01" min="0">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Payroll</button>
        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('checkAllEarnings')?.addEventListener('change', function() {
        document.querySelectorAll('.earning-check').forEach(cb => cb.checked = this.checked);
    });
    document.getElementById('checkAllDeductions')?.addEventListener('change', function() {
        document.querySelectorAll('.deduction-check').forEach(cb => cb.checked = this.checked);
    });
</script>
@endpush
@endsection
