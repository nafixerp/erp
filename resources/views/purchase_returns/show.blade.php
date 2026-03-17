@extends('layouts.app')
@section('title', __('Purchase Return') . ' ' . $purchaseReturn->return_no)
@section('page-title', __('Purchase Return') . ': ' . $purchaseReturn->return_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>{{ __('Return Details') }}</span>
        <div>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> {{ __('Print') }}</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Return No') }}:</th><td>{{ $purchaseReturn->return_no }}</td></tr>
                    <tr><th>{{ __('Date') }}:</th><td>{{ $purchaseReturn->date->format('d/m/Y') }}</td></tr>
                    <tr><th>{{ __('Status') }}:</th><td><span class="badge bg-{{ $purchaseReturn->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($purchaseReturn->status) }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Vendor') }}:</th><td>{{ $purchaseReturn->client->name ?? '-' }}</td></tr>
                    <tr>
                        <th>{{ __('Original Invoice') }}:</th>
                        <td>
                            @if($purchaseReturn->purchase)
                                <a href="{{ route('purchases.show', $purchaseReturn->purchase) }}">{{ $purchaseReturn->purchase->invoice_no }}</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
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
                        <th class="text-end">{{ __('Rate') }}</th>
                        <th class="text-end">{{ __('Amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseReturn->items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->item->name ?? '-' }}</td>
                        <td class="amount">{{ $item->quantity }}</td>
                        <td class="amount">{{ number_format($item->rate, 2) }}</td>
                        <td class="amount">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-md-6">
                @if($purchaseReturn->narration)
                    <p class="text-muted"><strong>{{ __('Narration') }}:</strong> {{ $purchaseReturn->narration }}</p>
                @endif
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr class="fw-bold fs-5"><th>{{ __('Net Amount') }}:</th><td class="amount">{{ number_format($purchaseReturn->net_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('purchase-returns.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back to Purchase Returns') }}</a>
@endsection
