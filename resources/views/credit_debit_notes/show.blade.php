@extends('layouts.app')
@section('title', __('Note') . ' ' . $note->note_no)
@section('page-title', ($note->type === 'credit' ? __('Credit Note') : __('Debit Note')) . ': ' . $note->note_no)

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>{{ __('Note Details') }}</span>
        <div>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> {{ __('Print') }}</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Note No') }}:</th><td>{{ $note->note_no }}</td></tr>
                    <tr><th>{{ __('Date') }}:</th><td>{{ $note->date->format('d/m/Y') }}</td></tr>
                    <tr><th>{{ __('Type') }}:</th><td><span class="badge bg-{{ $note->type === 'credit' ? 'success' : 'danger' }}">{{ ucfirst($note->type) }} {{ __('Note') }}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">{{ __('Client') }}:</th><td>{{ $note->client->name ?? '-' }}</td></tr>
                    <tr><th>{{ __('Account') }}:</th><td>{{ $note->account->name ?? '-' }}</td></tr>
                    <tr class="fw-bold fs-5"><th>{{ __('Amount') }}:</th><td class="amount">{{ number_format($note->amount, 2) }}</td></tr>
                </table>
            </div>
        </div>

        @if($note->narration)
            <p class="text-muted"><strong>{{ __('Narration') }}:</strong> {{ $note->narration }}</p>
        @endif
    </div>
</div>

<a href="{{ route('credit-debit-notes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back to Notes') }}</a>
@endsection
