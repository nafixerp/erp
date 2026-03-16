@extends('layouts.app')
@section('title', __('messages.currencies'))
@section('page-title', __('messages.currencies'))

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>{{ __('messages.currencies') }}</span>
        <a href="{{ route('currencies.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Currency</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead><tr><th>Code</th><th>Name</th><th>Symbol</th><th class="text-end">Exchange Rate</th><th>Base</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($currencies as $c)
                <tr>
                    <td><strong>{{ $c->code }}</strong></td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->symbol }}</td>
                    <td class="amount">{{ number_format($c->exchange_rate, 6) }}</td>
                    <td>@if($c->is_base)<i class="bi bi-star-fill text-warning"></i>@endif</td>
                    <td><span class="badge bg-{{ $c->active ? 'success' : 'secondary' }}">{{ $c->active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('currencies.edit', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        @if(!$c->is_base)
                        <form action="{{ route('currencies.set_base', $c) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-warning" title="Set as base"><i class="bi bi-star"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No currencies found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
