@extends('layouts.app')
@section('title', 'New Sales Order')
@section('page-title', 'Create Sales Order')

@section('content')
<form method="POST" action="{{ route('sales-orders.store') }}">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-2"><label class="form-label">Date</label><input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required></div>
        <div class="col-md-2"><label class="form-label">Order No</label><input type="text" name="order_no" class="form-control form-control-sm" value="{{ $nextNo }}"></div>
        <div class="col-md-3"><label class="form-label">Client</label>
            <select name="client_id" class="form-select form-select-sm select2" required>
                <option value="">Select</option>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select></div>
        <div class="col-md-2"><label class="form-label">Delivery Date</label><input type="date" name="delivery_date" class="form-control form-control-sm"></div>
    </div>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between"><span>Items</span><button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="bi bi-plus"></i></button></div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0"><thead><tr><th>Item</th><th>Qty</th><th>Rate</th><th></th></tr></thead><tbody id="itemRows"></tbody></table>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Save Order</button>
    <a href="{{ route('sales-orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
</form>
@push('scripts')
<script>
const items = @json($items); let idx = 0;
function addRow() {
    const r = document.createElement('tr'); r.id = `row_${idx}`;
    r.innerHTML = `<td><select name="items[${idx}][item_id]" class="form-select form-select-sm" required><option value="">Select</option>${items.map(i=>`<option value="${i.id}">${i.code} - ${i.name}</option>`).join('')}</select></td>
    <td><input type="number" name="items[${idx}][quantity]" class="form-control form-control-sm" step="0.001" value="1" required></td>
    <td><input type="number" name="items[${idx}][rate]" class="form-control form-control-sm" step="0.01" value="0" required></td>
    <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button></td>`;
    document.getElementById('itemRows').appendChild(r); idx++;
} addRow();
</script>
@endpush
@endsection
