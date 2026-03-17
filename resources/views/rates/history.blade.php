@extends('layouts.app')
@section('title', __('messages.rate_history'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.rate_history') }}</h5></div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3"><select name="rate_type" class="form-select form-select-sm"><option value="">{{ __('messages.all_types') }}</option>@foreach(['GRATE','SRATE','PGRATE','BULRATE'] as $t)<option value="{{ $t }}" {{ request('rate_type')==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
            <div class="col-md-2"><input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ __('messages.filter') }}</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.time') }}</th><th>{{ __('messages.type') }}</th><th class="text-end">{{ __('messages.rate') }}</th></tr></thead>
            <tbody>
            @forelse($history as $h)
            <tr><td>{{ $h->date->format('d/m/Y') }}</td><td>{{ $h->time }}</td><td>{{ $h->rate_type }}</td><td class="text-end">{{ number_format($h->rate, 4) }}</td></tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $history->withQueryString()->links() }}
    </div>
</div>
@endsection
