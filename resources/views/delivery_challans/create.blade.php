@extends('layouts.app')
@section('title', 'New Delivery Challan')
@section('page-title', 'Create Delivery Challan')

@section('content')
<form method="POST" action="{{ route('delivery-challans.store') }}" id="challanForm">
    @csrf
    <div class="card mb-3">
        <div class="card-header">Challan Details</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Date *</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Challan No</label>
                    <input type="text" name="challan_no" class="form-control form-control-sm" value="{{ old('challan_no', $nextNo ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client *</label>
                    <select name="client_id" class="form-select form-select-sm select2" required>
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Place</label>
                    <select name="place_id" class="form-select form-select-sm">
                        <option value="">Select Place</option>
                        @foreach($places as $place)
                            <option value="{{ $place->id }}" {{ old('place_id') == $place->id ? 'selected' : '' }}>{{ $place->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Vehicle No</label>
                    <input type="text" name="vehicle_no" class="form-control form-control-sm" value="{{ old('vehicle_no') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Transport</label>
                    <input type="text" name="transport" class="form-control form-control-sm" value="{{ old('transport') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Narration</label>
                    <textarea name="narration" class="form-control form-control-sm" rows="1">{{ old('narration') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>Items</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="bi bi-plus"></i> Add Item</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0" id="itemsTable">
                    <thead>
                        <tr>
                            <th width="30%">Item</th>
                            <th width="15%">Color</th>
                            <th width="15%">Size</th>
                            <th width="10%">Qty</th>
                            <th width="12%">Rate</th>
                            <th width="12%">Amount</th>
                            <th width="6%"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="5" class="text-end">Total:</td>
                            <td class="amount" id="grandTotal">0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Challan</button>
        <a href="{{ route('delivery-challans.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
const items = @json($items ?? []);
const colors = @json($colors ?? []);
const sizes = @json($sizes ?? []);
let rowIndex = 0;

function addRow() {
    const row = document.createElement('tr');
    row.id = `row_${rowIndex}`;
    row.innerHTML = `
        <td>
            <select name="items[${rowIndex}][item_id]" class="form-select form-select-sm" required>
                <option value="">Select Item</option>
                ${items.map(i => `<option value="${i.id}" data-rate="${i.retail_rate || 0}">${i.code ? i.code + ' - ' : ''}${i.name}</option>`).join('')}
            </select>
        </td>
        <td>
            <select name="items[${rowIndex}][color_id]" class="form-select form-select-sm">
                <option value="">-</option>
                ${colors.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
            </select>
        </td>
        <td>
            <select name="items[${rowIndex}][size_id]" class="form-select form-select-sm">
                <option value="">-</option>
                ${sizes.map(s => `<option value="${s.id}">${s.name}</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm" step="0.001" min="0.001" value="1" onchange="calcRow(${rowIndex})" required></td>
        <td><input type="number" name="items[${rowIndex}][rate]" class="form-control form-control-sm" step="0.01" value="0" onchange="calcRow(${rowIndex})"></td>
        <td class="amount" id="amt_${rowIndex}">0.00</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${rowIndex})"><i class="bi bi-trash"></i></button></td>
    `;
    document.getElementById('itemRows').appendChild(row);
    rowIndex++;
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
