@extends('layouts.app')
@section('title', __('New Transfer'))
@section('page-title', __('Create Stock Transfer'))

@section('content')
<form method="POST" action="{{ route('transfers.store') }}" id="transferForm">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-2">
            <label class="form-label">{{ __('Date') }}</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', date('Y-m-d')) }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">{{ __('Transfer No') }}</label>
            <input type="text" name="transfer_no" class="form-control form-control-sm" value="{{ old('transfer_no', $nextNo ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('From Place') }}</label>
            <select name="from_place_id" class="form-select form-select-sm" required>
                <option value="">{{ __('Select Place') }}</option>
                @foreach($places as $place)
                    <option value="{{ $place->id }}" {{ old('from_place_id') == $place->id ? 'selected' : '' }}>{{ $place->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">{{ __('To Place') }}</label>
            <select name="to_place_id" class="form-select form-select-sm" required>
                <option value="">{{ __('Select Place') }}</option>
                @foreach($places as $place)
                    <option value="{{ $place->id }}" {{ old('to_place_id') == $place->id ? 'selected' : '' }}>{{ $place->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>{{ __('Transfer Items') }}</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="bi bi-plus"></i> {{ __('Add Item') }}</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0" id="itemsTable">
                    <thead>
                        <tr>
                            <th width="40%">{{ __('Item') }}</th>
                            <th width="20%">{{ __('Qty') }}</th>
                            <th width="30%">{{ __('Remarks') }}</th>
                            <th width="10%"></th>
                        </tr>
                    </thead>
                    <tbody id="itemRows">
                    </tbody>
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
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ __('Save Transfer') }}</button>
        <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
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
            <select name="items[${rowIndex}][item_id]" class="form-select form-select-sm" required>
                <option value="">{{ __('Select Item') }}</option>
                ${items.map(i => `<option value="${i.id}">${i.code} - ${i.name}</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm" step="0.001" min="0.001" value="1" required></td>
        <td><input type="text" name="items[${rowIndex}][remarks]" class="form-control form-control-sm"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${rowIndex})"><i class="bi bi-trash"></i></button></td>
    `;
    document.getElementById('itemRows').appendChild(row);
    rowIndex++;
}

function removeRow(idx) {
    document.getElementById(`row_${idx}`)?.remove();
}

addRow();
</script>
@endpush
@endsection
