@extends('layouts.app')
@section('title', __('Transfer') . ' ' . $transfer->transfer_no)
@section('page-title', __('Stock Transfer') . ': ' . $transfer->transfer_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>{{ __('Transfer Details') }}</span>
        <div>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> {{ __('Print') }}</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Transfer No') }}:</th><td>{{ $transfer->transfer_no }}</td></tr>
                    <tr><th>{{ __('Date') }}:</th><td>{{ $transfer->date->format('d/m/Y') }}</td></tr>
                    <tr><th>{{ __('Status') }}:</th><td><span class="badge bg-{{ $transfer->status === 'completed' ? 'success' : ($transfer->status === 'in_transit' ? 'warning' : 'secondary') }}">{{ ucfirst($transfer->status) }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('From Place') }}:</th><td>{{ $transfer->fromPlace->name ?? '-' }}</td></tr>
                    <tr><th>{{ __('To Place') }}:</th><td>{{ $transfer->toPlace->name ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('Item') }}</th>
                        <th class="text-end">{{ __('Qty') }}</th>
                        <th>{{ __('Remarks') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transfer->items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->item->name ?? '-' }}</td>
                        <td class="amount">{{ $item->quantity }}</td>
                        <td>{{ $item->remarks ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($transfer->narration)
            <p class="text-muted mt-3"><strong>{{ __('Narration') }}:</strong> {{ $transfer->narration }}</p>
        @endif
    </div>
</div>

<a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back to Transfers') }}</a>
@endsection
