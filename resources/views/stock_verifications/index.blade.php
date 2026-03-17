@extends('layouts.app')
@section('title', __('messages.stock_verifications'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">{{ __('messages.stock_verifications') }}</h5>
        @if(Route::has('stock-verifications.create'))<a href="{{ route('stock-verifications.create') }}" class="btn btn-sm btn-primary">+ {{ __('messages.add_new') }}</a>@endif
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2"><input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ __('messages.filter') }}</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.doc_no') }}</th><th>{{ __('messages.description') }}</th><th class="text-end">{{ __('messages.amount') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($entries ?? $adjustments ?? $verifications ?? $items ?? $transfers ?? $vouchers ?? $campaigns ?? collect() as $record)
            <tr>
                <td>{{ ($record->date ?? $record->created_at)?->format('d/m/Y') }}</td>
                <td>{{ $record->doc_no ?? $record->voucher_no ?? $record->name ?? '' }}</td>
                <td>{{ $record->narration ?? $record->description ?? $record->remarks ?? '' }}</td>
                <td class="text-end">{{ number_format($record->amount ?? $record->total_amount ?? 0, 2) }}</td>
                <td><a href="{{ route('stock-verifications.show', $record) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view') }}</a></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
