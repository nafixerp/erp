@extends('layouts.app')
@section('title', 'New Journal Entry')
@section('page-title', 'Create Journal Entry (Double Entry)')

@section('content')
<form method="POST" action="{{ route('journal.store') }}">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-2"><label class="form-label">Date</label><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
        <div class="col-md-2">
            <label class="form-label">Voucher Type</label>
            <select name="voucher_type" class="form-select">
                <option value="Journal">Journal</option>
                <option value="Contra">Contra</option>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Narration</label><input type="text" name="narration" class="form-control"></div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>Entry Lines (Debit = Credit)</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addLine()"><i class="bi bi-plus"></i> Add Line</button>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0">
                <thead><tr><th width="40%">Account</th><th width="20%">Debit</th><th width="20%">Credit</th><th width="15%">Narration</th><th width="5%"></th></tr></thead>
                <tbody id="lines"></tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td class="text-end">Totals:</td>
                        <td class="amount" id="totalDebit">0.00</td>
                        <td class="amount" id="totalCredit">0.00</td>
                        <td id="balanceMsg"></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-primary" id="submitBtn"><i class="bi bi-check-lg"></i> Save Journal Entry</button>
    <a href="{{ route('journal.index') }}" class="btn btn-outline-secondary">Cancel</a>
</form>

@push('scripts')
<script>
const accounts = @json($accounts);
let idx = 0;

function addLine() {
    const row = document.createElement('tr');
    row.id = `line_${idx}`;
    row.innerHTML = `
        <td><select name="lines[${idx}][account_id]" class="form-select form-select-sm" required>
            <option value="">Select</option>
            ${accounts.map(a => `<option value="${a.id}">${a.name}</option>`).join('')}
        </select></td>
        <td><input type="number" name="lines[${idx}][debit]" class="form-control form-control-sm" step="0.01" value="0" onchange="calcTotals()"></td>
        <td><input type="number" name="lines[${idx}][credit]" class="form-control form-control-sm" step="0.01" value="0" onchange="calcTotals()"></td>
        <td><input type="text" name="lines[${idx}][narration]" class="form-control form-control-sm"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('line_${idx}').remove();calcTotals()"><i class="bi bi-trash"></i></button></td>
    `;
    document.getElementById('lines').appendChild(row);
    idx++;
}

function calcTotals() {
    let d = 0, c = 0;
    document.querySelectorAll('[name$="[debit]"]').forEach(el => d += parseFloat(el.value) || 0);
    document.querySelectorAll('[name$="[credit]"]').forEach(el => c += parseFloat(el.value) || 0);
    document.getElementById('totalDebit').textContent = d.toFixed(2);
    document.getElementById('totalCredit').textContent = c.toFixed(2);
    const balanced = Math.abs(d - c) < 0.01;
    document.getElementById('balanceMsg').innerHTML = balanced ? '<span class="text-success">Balanced</span>' : '<span class="text-danger">Not Balanced</span>';
    document.getElementById('submitBtn').disabled = !balanced;
}

addLine(); addLine();
</script>
@endpush
@endsection
