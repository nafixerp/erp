@extends('layouts.app')
@section('title', __('Credit & Debit Notes'))
@section('page-title', __('Credit & Debit Notes'))

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ __('Credit & Debit Notes') }}</span>
        <a href="{{ route('credit-debit-notes.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> {{ __('New Note') }}</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">{{ __('All Types') }}</option>
                    <option value="credit" {{ request('type') === 'credit' ? 'selected' : '' }}>{{ __('Credit Note') }}</option>
                    <option value="debit" {{ request('type') === 'debit' ? 'selected' : '' }}>{{ __('Debit Note') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-primary">{{ __('Filter') }}</button>
                <a href="{{ route('credit-debit-notes.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Clear') }}</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Note No') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Client') }}</th>
                        <th class="text-end">{{ __('Amount') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notes as $note)
                    <tr>
                        <td>{{ $note->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('credit-debit-notes.show', $note) }}">{{ $note->note_no }}</a></td>
                        <td><span class="badge bg-{{ $note->type === 'credit' ? 'success' : 'danger' }}">{{ ucfirst($note->type) }}</span></td>
                        <td>{{ $note->client->name ?? '-' }}</td>
                        <td class="amount">{{ number_format($note->amount, 2) }}</td>
                        <td>
                            <a href="{{ route('credit-debit-notes.show', $note) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">{{ __('No credit/debit notes found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $notes->withQueryString()->links() }}
    </div>
</div>
@endsection
