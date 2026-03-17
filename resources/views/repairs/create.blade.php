@extends('layouts.app')
@section('title', __('messages.new_repair'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.new_repair') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('repairs.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">{{ __('messages.date') }} *</label><input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" class="form-control form-control-sm" required></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.client') }} *</label><select name="client_id" class="form-select form-select-sm" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.slip_no') }}</label><input type="text" name="slip_no" class="form-control form-control-sm"></div>
                <div class="col-md-3"><label class="form-label">{{ __('messages.expected_date') }}</label><input type="date" name="expected_date" class="form-control form-control-sm"></div>
            </div>
            <div class="row g-3 mt-1"><div class="col-12"><label class="form-label">{{ __('messages.complaint') }}</label><textarea name="complaint" class="form-control form-control-sm" rows="2"></textarea></div></div>
            <h6 class="mt-3">{{ __('messages.items') }}</h6>
            <table class="table table-sm" id="itemsTable">
                <thead><tr><th>{{ __('messages.part') }}</th><th>{{ __('messages.description') }}</th><th>{{ __('messages.weight') }}</th><th>{{ __('messages.amount') }}</th></tr></thead>
                <tbody><tr>
                    <td><select name="items[0][part]" class="form-select form-select-sm"><option value="">-</option>@foreach($parts as $p)<option value="{{ $p->part }}">{{ $p->part }}</option>@endforeach</select></td>
                    <td><input type="text" name="items[0][description]" class="form-control form-control-sm"></td>
                    <td><input type="number" step="0.001" name="items[0][weight]" value="0" class="form-control form-control-sm"></td>
                    <td><input type="number" step="0.01" name="items[0][amount]" value="0" class="form-control form-control-sm"></td>
                </tr></tbody>
            </table>
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save') }}</button> <a href="{{ route('repairs.index') }}" class="btn btn-secondary btn-sm">{{ __('messages.cancel') }}</a></div>
        </form>
    </div>
</div>
@endsection
