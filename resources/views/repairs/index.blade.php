@extends('layouts.app')
@section('title', __('messages.repairs'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">{{ __('messages.repairs') }}</h5><a href="{{ route('repairs.create') }}" class="btn btn-sm btn-primary">+ {{ __('messages.new_repair') }}</a></div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2"><select name="status" class="form-select form-select-sm"><option value="">{{ __('messages.all') }}</option>@foreach(['pending','in_progress','completed','delivered'] as $s)<option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach</select></div>
            <div class="col-md-2"><input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ __('messages.filter') }}</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.doc_no') }}</th><th>{{ __('messages.client') }}</th><th>{{ __('messages.status') }}</th><th class="text-end">{{ __('messages.amount') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($repairs as $r)
            <tr><td>{{ $r->date->format('d/m/Y') }}</td><td>{{ $r->doc_no }}</td><td>{{ $r->client->name }}</td><td><span class="badge bg-{{ $r->status=='completed'?'success':($r->status=='pending'?'warning':'info') }}">{{ $r->status }}</span></td><td class="text-end">{{ number_format($r->total_amount, 2) }}</td><td><a href="{{ route('repairs.show', $r) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view') }}</a></td></tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $repairs->withQueryString()->links() }}
    </div>
</div>
@endsection
