@extends('layouts.app')
@section('title', __('messages.multi_barcode_entry'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.multi_barcode_entry') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('barcodes.multi-store') }}">
            @csrf
            <table class="table table-sm" id="entryTable">
                <thead><tr><th>{{ __('messages.item') }}</th><th>{{ __('messages.purity') }}</th><th>{{ __('messages.gross_wt') }}</th><th>{{ __('messages.stone_wt') }}</th><th>{{ __('messages.mc') }}</th><th>{{ __('messages.touch') }}</th><th>{{ __('messages.rate') }}</th><th></th></tr></thead>
                <tbody id="entryBody">
                    <tr>
                        <td><select name="entries[0][item_code]" class="form-select form-select-sm">@foreach($items as $i)<option value="{{ $i->code }}">{{ $i->name }}</option>@endforeach</select></td>
                        <td><select name="entries[0][purity_code]" class="form-select form-select-sm"><option value="">-</option>@foreach($purities as $p)<option value="{{ $p->code }}">{{ $p->name }}</option>@endforeach</select></td>
                        <td><input type="number" step="0.001" name="entries[0][gross_weight]" class="form-control form-control-sm" required></td>
                        <td><input type="number" step="0.001" name="entries[0][stone_weight]" value="0" class="form-control form-control-sm"></td>
                        <td><input type="number" step="0.01" name="entries[0][mc]" value="0" class="form-control form-control-sm"></td>
                        <td><input type="number" step="0.0001" name="entries[0][touch]" value="0" class="form-control form-control-sm"></td>
                        <td><input type="number" step="0.01" name="entries[0][rate]" value="0" class="form-control form-control-sm"></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addRow()">+ {{ __('messages.add_row') }}</button>
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save_all') }}</button></div>
        </form>
    </div>
</div>
<script>
let rowIdx = 1;
function addRow() {
    const row = document.querySelector('#entryBody tr').cloneNode(true);
    row.querySelectorAll('[name]').forEach(el => { el.name = el.name.replace(/\[\d+\]/, `[${rowIdx}]`); el.value = el.tagName === 'SELECT' ? el.value : ''; });
    document.getElementById('entryBody').appendChild(row);
    rowIdx++;
}
</script>
@endsection
