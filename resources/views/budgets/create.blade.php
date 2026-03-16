@extends('layouts.app')
@section('title', 'New Budget')
@section('page-title', 'Create Budget')

@section('content')
<form method="POST" action="{{ route('budgets.store') }}" id="budgetForm">
    @csrf
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Budget Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-sm" required value="{{ old('name') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Financial Year <span class="text-danger">*</span></label>
                    <select name="financial_year_id" class="form-select form-select-sm" required>
                        <option value="">Select Year</option>
                        @foreach($financialYears as $fy)
                        <option value="{{ $fy->id }}" {{ old('financial_year_id') == $fy->id ? 'selected' : '' }}>{{ $fy->name ?? $fy->year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control form-control-sm" required value="{{ old('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control form-control-sm" required value="{{ old('end_date') }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Budget Lines --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Budget Lines</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addRow"><i class="bi bi-plus"></i> Add Account</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover" id="budgetTable">
                    <thead>
                        <tr>
                            <th style="min-width: 200px;">Account</th>
                            @for($m = 1; $m <= 12; $m++)
                            <th class="text-end" style="min-width: 100px;">{{ date('M', mktime(0, 0, 0, $m, 1)) }}</th>
                            @endfor
                            <th class="text-end" style="min-width: 110px;">Total</th>
                            <th style="width: 40px;"></th>
                        </tr>
                    </thead>
                    <tbody id="budgetLines">
                        <tr class="budget-row" data-row="0">
                            <td>
                                <select name="lines[0][account_id]" class="form-select form-select-sm select2">
                                    <option value="">Select Account</option>
                                    @foreach($accounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            @for($m = 1; $m <= 12; $m++)
                            <td>
                                <input type="number" name="lines[0][month_{{ $m }}]" class="form-control form-control-sm text-end month-input" step="0.01" min="0" value="0" data-row="0">
                            </td>
                            @endfor
                            <td class="text-end fw-bold row-total pt-2">0.00</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Budget</button>
        <a href="{{ route('budgets.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
    let rowIndex = 1;

    document.getElementById('addRow')?.addEventListener('click', function() {
        const tbody = document.getElementById('budgetLines');
        const firstRow = tbody.querySelector('.budget-row');
        const newRow = firstRow.cloneNode(true);

        newRow.dataset.row = rowIndex;
        newRow.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/\[\d+\]/, '[' + rowIndex + ']');
            if (el.tagName === 'INPUT') el.value = el.type === 'number' ? '0' : '';
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            if (el.dataset.row !== undefined) el.dataset.row = rowIndex;
        });
        newRow.querySelector('.row-total').textContent = '0.00';

        tbody.appendChild(newRow);
        rowIndex++;
    });

    document.getElementById('budgetLines')?.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            const rows = this.querySelectorAll('.budget-row');
            if (rows.length > 1) {
                e.target.closest('.budget-row').remove();
            }
        }
    });

    document.getElementById('budgetLines')?.addEventListener('input', function(e) {
        if (e.target.classList.contains('month-input')) {
            const row = e.target.closest('.budget-row');
            let total = 0;
            row.querySelectorAll('.month-input').forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            row.querySelector('.row-total').textContent = total.toFixed(2);
        }
    });
</script>
@endpush
@endsection
