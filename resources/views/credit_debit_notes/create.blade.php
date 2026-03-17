@extends('layouts.app')
@section('title', __('New Credit/Debit Note'))
@section('page-title', __('Create Credit/Debit Note'))

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('credit-debit-notes.store') }}">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('Type') }}</label>
                    <div class="mt-1">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="typeCredit" value="credit" {{ old('type', 'credit') === 'credit' ? 'checked' : '' }}>
                            <label class="form-check-label" for="typeCredit">{{ __('Credit Note') }}</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="typeDebit" value="debit" {{ old('type') === 'debit' ? 'checked' : '' }}>
                            <label class="form-check-label" for="typeDebit">{{ __('Debit Note') }}</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Date') }}</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Note No') }}</label>
                    <input type="text" name="note_no" class="form-control form-control-sm" value="{{ old('note_no', $nextNo ?? '') }}">
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('Client') }}</label>
                    <select name="client_id" class="form-select form-select-sm" required>
                        <option value="">{{ __('Select Client') }}</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Account') }}</label>
                    <select name="account_id" class="form-select form-select-sm" required>
                        <option value="">{{ __('Select Account') }}</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>{{ $account->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Amount') }}</label>
                    <input type="number" name="amount" class="form-control form-control-sm" step="0.01" min="0.01" value="{{ old('amount') }}" required>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label">{{ __('Narration') }}</label>
                    <textarea name="narration" class="form-control form-control-sm" rows="2">{{ old('narration') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ __('Save Note') }}</button>
                <a href="{{ route('credit-debit-notes.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
