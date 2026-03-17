@extends('layouts.app')
@section('title', __('New Purchase Return'))
@section('page-title', __('Create Purchase Return'))

@section('content')
<form method="POST" action="{{ route('purchase-returns.store') }}" id="returnForm">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-2">
            <label class="form-label">{{ __('Date') }}</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', date('Y-m-d')) }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">{{ __('Return No') }}</label>
            <input type="text" name="return_no" class="form-control form-control-sm" value="{{ old('return_no', $nextNo ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('Vendor') }}</label>
            <select name="client_id" class="form-select form-select-sm" required>
                <option value="">{{ __('Select Vendor') }}</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('Original Invoice') }}</label>
            <select name="purchase_id" class="form-select form-select-sm">
                <option value="">{{ __('Select Invoice') }}</option>
                @foreach($purchases as $purchase)
                    <option value="{{ $purchase->id }}" {{ old('purchase_id') == $purchase->id ? 'selected' : '' }}>{{ $purchase->invoice_no }} - {{ $purchase->client->name ?? '' }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>{{ __('Return Items') }}</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="bi bi-plus"></i> {{ __('Add Item') }}</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0" id="itemsTable">
                    <thead>
                        <tr>
                            <th width="35%">{{ __('Item') }}</th>
                            <th width="15%">{{ __('Qty') }}</th>
                            <th width="15%">{{ __('Rate') }}</th>
                            <th width="15%">{{ __('Amount') }}</th>
                            <th width="5%"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">{{ __('Total') }}:</td>
                            <td class="amount" id="grandTotal">0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label">{{ __('Narration') }}</label>
            <textarea name="narration" class="form-control form-control-sm" rows="2">{{ old('narration') }}</textarea>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ __('Save Return') }}</button>
        <a href="{{ route('purchase-returns.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
    </div>
</form>

@push('scripts')
<script>
const items = @json($items);
let rowIndex = 0;

function addRow() {
    const row = document.createElement('tr');
    row.id = `row_${rowIndex}`;
    row.innerHTML = `
        <td>
            <select name="items[${rowIndex}][item_id]" class="form-select form-select-sm" onchange="itemSelected(${rowIndex}, this)" required>
                <option value="">{{ __('Select Item') }}</option>
                ${items.map(i => `<option value="${i.id}" data-rate="${i.purchase_rate || i.retail_rate}">${i.code} - ${i.name}</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm" step="0.001" min="0.001" value="1" onchange="calcRow(${rowIndex})" required></td>
        <td><input type="number" name="items[${rowIndex}][rate]" class="form-control form-control-sm" step="0.01" value="0" onchange="calcRow(${rowIndex})" required></td>
        <td class="amount" id="amt_${rowIndex}">0.00</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${rowIndex})"><i class="bi bi-trash"></i></button></td>
    `;
    document.getElementById('itemRows').appendChild(row);
    rowIndex++;
}

function itemSelected(idx, sel) {
    const opt = sel.options[sel.selectedIndex];
    document.querySelector(`[name="items[${idx}][rate]"]`).value = opt.dataset.rate || 0;
    calcRow(idx);
}

function calcRow(idx) {
    const qty = parseFloat(document.querySelector(`[name="items[${idx}][quantity]"]`).value) || 0;
    const rate = parseFloat(document.querySelector(`[name="items[${idx}][rate]"]`).value) || 0;
    const amount = qty * rate;
    document.getElementById(`amt_${idx}`).textContent = amount.toFixed(2);
    calcTotals();
}

function removeRow(idx) {
    document.getElementById(`row_${idx}`)?.remove();
    calcTotals();
}

function calcTotals() {
    let total = 0;
    document.querySelectorAll('[id^="amt_"]').forEach(el => total += parseFloat(el.textContent) || 0);
    document.getElementById('grandTotal').textContent = total.toFixed(2);
}

addRow();
</script>
@endpush
@endsection
