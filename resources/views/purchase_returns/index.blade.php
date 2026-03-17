@extends('layouts.app')
@section('title', __('Purchase Returns'))
@section('page-title', __('Purchase Returns'))

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ __('Purchase Returns') }}</span>
        <a href="{{ route('purchase-returns.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> {{ __('New Return') }}</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="{{ __('Search return no or vendor...') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">{{ __('Filter') }}</button>
                <a href="{{ route('purchase-returns.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Clear') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Return No') }}</th>
                        <th>{{ __('Vendor') }}</th>
                        <th>{{ __('Original Invoice') }}</th>
                        <th class="text-end">{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseReturns as $return)
                    <tr>
                        <td>{{ $return->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('purchase-returns.show', $return) }}">{{ $return->return_no }}</a></td>
                        <td>{{ $return->client->name ?? '-' }}</td>
                        <td>
                            @if($return->purchase)
                                <a href="{{ route('purchases.show', $return->purchase) }}">{{ $return->purchase->invoice_no }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="amount">{{ number_format($return->net_amount, 2) }}</td>
                        <td><span class="badge bg-{{ $return->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($return->status) }}</span></td>
                        <td>
                            <a href="{{ route('purchase-returns.show', $return) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">{{ __('No purchase returns found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $purchaseReturns->withQueryString()->links() }}
    </div>
</div>
@endsection
