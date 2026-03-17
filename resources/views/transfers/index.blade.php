@extends('layouts.app')
@section('title', __('Stock Transfers'))
@section('page-title', __('Stock Transfers'))

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ __('Stock Transfers') }}</span>
        <a href="{{ route('transfers.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> {{ __('New Transfer') }}</a>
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
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="{{ __('Search transfer no...') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">{{ __('Filter') }}</button>
                <a href="{{ route('transfers.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Clear') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Transfer No') }}</th>
                        <th>{{ __('From Place') }}</th>
                        <th>{{ __('To Place') }}</th>
                        <th class="text-end">{{ __('Items Count') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transfers as $transfer)
                    <tr>
                        <td>{{ $transfer->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('transfers.show', $transfer) }}">{{ $transfer->transfer_no }}</a></td>
                        <td>{{ $transfer->fromPlace->name ?? '-' }}</td>
                        <td>{{ $transfer->toPlace->name ?? '-' }}</td>
                        <td class="text-end">{{ $transfer->items_count ?? $transfer->items->count() }}</td>
                        <td><span class="badge bg-{{ $transfer->status === 'completed' ? 'success' : ($transfer->status === 'in_transit' ? 'warning' : 'secondary') }}">{{ ucfirst($transfer->status) }}</span></td>
                        <td>
                            <a href="{{ route('transfers.show', $transfer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">{{ __('No transfers found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $transfers->withQueryString()->links() }}
    </div>
</div>
@endsection
