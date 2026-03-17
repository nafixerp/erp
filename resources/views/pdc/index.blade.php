@extends('layouts.app')
@section('title', __('messages.pdc_cheques'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">{{ __('messages.pdc_cheques') }}</h5><a href="{{ route('pdc.create') }}" class="btn btn-sm btn-primary">+ {{ __('messages.add_new') }}</a></div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2"><select name="type" class="form-select form-select-sm"><option value="">{{ __('messages.all') }}</option><option value="received" {{ request('type')=='received'?'selected':'' }}>{{ __('messages.received') }}</option><option value="issued" {{ request('type')=='issued'?'selected':'' }}>{{ __('messages.issued') }}</option></select></div>
            <div class="col-md-2"><select name="status" class="form-select form-select-sm"><option value="">{{ __('messages.all') }}</option>@foreach(['pending','cleared','bounced'] as $s)<option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach</select></div>
            <div class="col-md-2"><input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ __('messages.filter') }}</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.type') }}</th><th>{{ __('messages.client') }}</th><th>{{ __('messages.cheque_no') }}</th><th>{{ __('messages.cheque_date') }}</th><th class="text-end">{{ __('messages.amount') }}</th><th>{{ __('messages.status') }}</th><th></th></tr></thead>
            <tbody>@forelse($entries as $e)<tr><td><span class="badge bg-{{ $e->type=='received'?'success':'info' }}">{{ $e->type }}</span></td><td>{{ $e->client->name }}</td><td>{{ $e->cheque_no }}</td><td>{{ $e->cheque_date->format('d/m/Y') }}</td><td class="text-end">{{ number_format($e->amount, 2) }}</td><td><span class="badge bg-{{ $e->status=='cleared'?'success':($e->status=='bounced'?'danger':'warning') }}">{{ $e->status }}</span></td><td><a href="{{ route('pdc.show', $e) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view') }}</a></td></tr>@empty<tr><td colspan="7" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>@endforelse</tbody>
        </table>
        {{ $entries->withQueryString()->links() }}
    </div>
</div>
@endsection
