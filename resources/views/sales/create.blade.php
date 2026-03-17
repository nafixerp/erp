@extends('layouts.app')
@section('title', 'New Sale')
@section('page-title', 'Create Sales Invoice')

@section('content')
<form method="POST" action="{{ route('sales.store') }}" id="saleForm">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-2">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', date('Y-m-d')) }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Invoice No</label>
            <input type="text" name="invoice_no" class="form-control form-control-sm" value="{{ old('invoice_no', $nextNo) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Client</label>
            <select name="client_id" class="form-select form-select-sm select2" required>
                <option value="">Select Client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Bill Type</label>
            <select name="bill_type_id" class="form-select form-select-sm">
                <option value="">Select</option>
                @foreach($billTypes as $bt)
                    <option value="{{ $bt->id }}">{{ $bt->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Place/Godown</label>
            <select name="place_id" class="form-select form-select-sm">
                <option value="">Select</option>
                @foreach($places as $place)
                    <option value="{{ $place->id }}">{{ $place->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <label class="form-label">Payment</label>
            <select name="payment_mode" class="form-select form-select-sm">
                <option value="credit">Credit</option>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
            </select>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>Invoice Items</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="bi bi-plus"></i> Add Item</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0" id="itemsTable">
                    <thead>
                        <tr>
                            <th width="25%">Item</th>
                            <th width="8%">Qty</th>
                            <th width="10%">Rate</th>
                            <th width="8%">Disc %</th>
                            <th width="10%">Amount</th>
                            <th width="8%">Tax %</th>
                            <th width="10%">Tax Amt</th>
                            <th width="12%">Total</th>
                            <th width="5%"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">Totals:</td>
                            <td class="amount" id="totalAmount">0.00</td>
                            <td></td>
                            <td class="amount" id="totalTax">0.00</td>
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
            <label class="form-label">Narration</label>
            <textarea name="narration" class="form-control form-control-sm" rows="2">{{ old('narration') }}</textarea>
        </div>
        <div class="col-md-2">
            <label class="form-label">Salesman</label>
            <select name="salesman_id" class="form-select form-select-sm">
                <option value="">Select</option>
                @foreach($salesmen as $sm)
                    <option value="{{ $sm->id }}">{{ $sm->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Vehicle No</label>
            <input type="text" name="vehicle_no" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label">E-Way Bill</label>
            <input type="text" name="eway_bill" class="form-control form-control-sm">
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Invoice</button>
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
                <option value="">Select Item</option>
                ${items.map(i => `<option value="${i.id}" data-rate="${i.retail_rate}" data-tax="${i.tax_group?.sgst_rate ? (parseFloat(i.tax_group.sgst_rate) + parseFloat(i.tax_group.cgst_rate)) : 0}">${i.code} - ${i.name}</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm" step="0.001" min="0.001" value="1" onchange="calcRow(${rowIndex})" required></td>
        <td><input type="number" name="items[${rowIndex}][rate]" class="form-control form-control-sm" step="0.01" value="0" onchange="calcRow(${rowIndex})" required></td>
        <td><input type="number" name="items[${rowIndex}][discount_pct]" class="form-control form-control-sm" step="0.01" value="0" onchange="calcRow(${rowIndex})"></td>
        <td class="amount" id="amt_${rowIndex}">0.00</td>
        <td class="amount" id="taxpct_${rowIndex}">0%</td>
        <td class="amount" id="taxamt_${rowIndex}">0.00</td>
        <td class="amount fw-bold" id="total_${rowIndex}">0.00</td>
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
    const disc = parseFloat(document.querySelector(`[name="items[${idx}][discount_pct]"]`).value) || 0;
    const sel = document.querySelector(`[name="items[${idx}][item_id]"]`);
    const taxPct = parseFloat(sel.options[sel.selectedIndex]?.dataset?.tax) || 0;

    const amount = qty * rate;
    const discAmt = amount * disc / 100;
    const taxable = amount - discAmt;
    const taxAmt = taxable * taxPct / 100;
    const total = taxable + taxAmt;

    document.getElementById(`amt_${idx}`).textContent = taxable.toFixed(2);
    document.getElementById(`taxpct_${idx}`).textContent = taxPct + '%';
    document.getElementById(`taxamt_${idx}`).textContent = taxAmt.toFixed(2);
    document.getElementById(`total_${idx}`).textContent = total.toFixed(2);

    calcTotals();
}

function removeRow(idx) {
    document.getElementById(`row_${idx}`)?.remove();
    calcTotals();
}

function calcTotals() {
    let totalAmt = 0, totalTax = 0, grandTotal = 0;
    document.querySelectorAll('[id^="amt_"]').forEach(el => totalAmt += parseFloat(el.textContent) || 0);
    document.querySelectorAll('[id^="taxamt_"]').forEach(el => totalTax += parseFloat(el.textContent) || 0);
    grandTotal = totalAmt + totalTax;
    document.getElementById('totalAmount').textContent = totalAmt.toFixed(2);
    document.getElementById('totalTax').textContent = totalTax.toFixed(2);
    document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
}

addRow();
</script>
@endpush
@endsection
