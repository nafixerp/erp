@extends('layouts.app')
@section('title', __('Sales Returns'))
@section('page-title', __('Sales Returns'))

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ __('Sales Returns') }}</span>
        <a href="{{ route('sales-returns.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> {{ __('New Return') }}</a>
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
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="{{ __('Search return no or customer...') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">{{ __('Filter') }}</button>
                <a href="{{ route('sales-returns.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Clear') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Return No') }}</th>
                        <th>{{ __('Customer') }}</th>
                        <th>{{ __('Original Invoice') }}</th>
                        <th class="text-end">{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesReturns as $return)
                    <tr>
                        <td>{{ $return->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('sales-returns.show', $return) }}">{{ $return->return_no }}</a></td>
                        <td>{{ $return->client->name ?? '-' }}</td>
                        <td>
                            @if($return->sale)
                                <a href="{{ route('sales.show', $return->sale) }}">{{ $return->sale->invoice_no }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="amount">{{ number_format($return->net_amount, 2) }}</td>
                        <td><span class="badge bg-{{ $return->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($return->status) }}</span></td>
                        <td>
                            <a href="{{ route('sales-returns.show', $return) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">{{ __('No sales returns found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $salesReturns->withQueryString()->links() }}
    </div>
</div>
@endsection
