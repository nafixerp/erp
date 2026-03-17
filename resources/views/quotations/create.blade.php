@extends('layouts.app')
@section('title', 'New Quotation')
@section('page-title', 'Create Quotation')

@section('content')
<form method="POST" action="{{ route('quotations.store') }}">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-2"><label class="form-label">Date</label><input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required></div>
        <div class="col-md-2"><label class="form-label">Quotation No</label><input type="text" name="quotation_no" class="form-control form-control-sm" value="{{ $nextNo }}"></div>
        <div class="col-md-3"><label class="form-label">Client</label>
            <select name="client_id" class="form-select form-select-sm select2" required>
                <option value="">Select</option>
                @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><label class="form-label">Valid Until</label><input type="date" name="valid_until" class="form-control form-control-sm"></div>
        <div class="col-md-3"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control form-control-sm"></div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>Items</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="bi bi-plus"></i> Add</button>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0">
                <thead><tr><th>Item</th><th>Qty</th><th>Rate</th><th>Amount</th><th></th></tr></thead>
                <tbody id="itemRows"></tbody>
            </table>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6"><label class="form-label">Terms</label><textarea name="terms" class="form-control form-control-sm" rows="3"></textarea></div>
        <div class="col-md-6"><label class="form-label">Notes</label><textarea name="footer_notes" class="form-control form-control-sm" rows="3"></textarea></div>
    </div>

    <button type="submit" class="btn btn-primary">Save Quotation</button>
    <a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">Cancel</a>
</form>

@push('scripts')
<script>
const items = @json($items);
let idx = 0;
function addRow() {
    const row = document.createElement('tr');
    row.id = `row_${idx}`;
    row.innerHTML = `<td><select name="items[${idx}][item_id]" class="form-select form-select-sm" required>
        <option value="">Select</option>${items.map(i => `<option value="${i.id}" data-rate="${i.retail_rate}">${i.code} - ${i.name}</option>`).join('')}
    </select></td>
    <td><input type="number" name="items[${idx}][quantity]" class="form-control form-control-sm" step="0.001" value="1" required></td>
    <td><input type="number" name="items[${idx}][rate]" class="form-control form-control-sm" step="0.01" value="0" required></td>
    <td><input type="number" name="items[${idx}][discount_pct]" class="form-control form-control-sm" step="0.01" value="0"></td>
    <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('row_${idx}').remove()"><i class="bi bi-trash"></i></button></td>`;
    document.getElementById('itemRows').appendChild(row);
    idx++;
}
addRow();
</script>
@endpush
@endsection
