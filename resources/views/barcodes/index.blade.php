@extends('layouts.app')
@section('title', __('messages.barcodes'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('messages.barcodes') }}</h5>
        <div><a href="{{ route('barcodes.create') }}" class="btn btn-sm btn-primary">+ {{ __('messages.single_entry') }}</a> <a href="{{ route('barcodes.multi-create') }}" class="btn btn-sm btn-outline-primary">+ {{ __('messages.multi_entry') }}</a></div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('messages.search') }}"></div>
            <div class="col-md-2"><select name="status" class="form-select form-select-sm"><option value="">{{ __('messages.all') }}</option><option value="available" {{ request('status')=='available'?'selected':'' }}>{{ __('messages.available') }}</option><option value="sold" {{ request('status')=='sold'?'selected':'' }}>{{ __('messages.sold') }}</option></select></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ __('messages.filter') }}</button></div>
        </form>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.barcode') }}</th><th>{{ __('messages.item') }}</th><th class="text-end">{{ __('messages.gross_wt') }}</th><th class="text-end">{{ __('messages.net_wt') }}</th><th class="text-end">{{ __('messages.amount') }}</th><th>{{ __('messages.status') }}</th></tr></thead>
            <tbody>
            @forelse($barcodes as $b)
            <tr><td><a href="{{ route('barcodes.show', $b) }}">{{ $b->barcode_no }}</a></td><td>{{ $b->item_name }}</td><td class="text-end">{{ number_format($b->gross_weight, 3) }}</td><td class="text-end">{{ number_format($b->net_weight, 3) }}</td><td class="text-end">{{ number_format($b->amount, 2) }}</td><td><span class="badge bg-{{ $b->status=='available'?'success':'secondary' }}">{{ $b->status }}</span></td></tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $barcodes->withQueryString()->links() }}
    </div>
</div>
@endsection
