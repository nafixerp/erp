@extends('layouts.app')
@section('title', __('messages.barcode_entry'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.single_barcode_entry') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('barcodes.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">{{ __('messages.barcode_no') }}</label><input type="text" name="barcode_no" class="form-control form-control-sm" placeholder="{{ __('messages.auto_generate') }}"></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.item') }} *</label><select name="item_code" class="form-select form-select-sm" required>@foreach($items as $i)<option value="{{ $i->code }}">{{ $i->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.purity') }}</label><select name="purity_code" class="form-select form-select-sm"><option value="">-</option>@foreach($purities as $p)<option value="{{ $p->code }}">{{ $p->name }} ({{ $p->touch }})</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.stock_type') }}</label><select name="stock_type" class="form-select form-select-sm"><option value="">-</option>@foreach($stockTypes as $s)<option value="{{ $s->code }}">{{ $s->name }}</option>@endforeach</select></div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-2"><label class="form-label">{{ __('messages.gross_wt') }} *</label><input type="number" step="0.001" name="gross_weight" class="form-control form-control-sm" required></div>
                <div class="col-md-2"><label class="form-label">{{ __('messages.stone_wt') }}</label><input type="number" step="0.001" name="stone_weight" value="0" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">{{ __('messages.stone_amt') }}</label><input type="number" step="0.01" name="stone_amount" value="0" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">{{ __('messages.mc') }}</label><input type="number" step="0.01" name="mc" value="0" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">{{ __('messages.wastage') }}</label><input type="number" step="0.0001" name="wastage" value="0" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">{{ __('messages.touch') }}</label><input type="number" step="0.0001" name="touch" value="0" class="form-control form-control-sm"></div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-2"><label class="form-label">{{ __('messages.rate') }}</label><input type="number" step="0.01" name="rate" value="0" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label">{{ __('messages.va_percent') }}</label><input type="number" step="0.01" name="va_perc" value="0" class="form-control form-control-sm"></div>
            </div>
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save') }}</button> <a href="{{ route('barcodes.index') }}" class="btn btn-secondary btn-sm">{{ __('messages.cancel') }}</a></div>
        </form>
    </div>
</div>
@endsection
