@extends('layouts.app')
@section('title', __('messages.item_sub_groups'))
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('messages.item_sub_groups') }}</h5>
        <a href="{{ route('item-sub-groups.create') }}" class="btn btn-sm btn-primary">+ {{ __('messages.add_new') }}</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>{{ __('messages.code') }}</th><th>{{ __('messages.name') }}</th><th class="text-end">{{ __('messages.actions') }}</th></tr></thead>
            <tbody>
            @forelse($records ?? $groups ?? $subGroups ?? $types ?? $prefixes ?? collect() as $record)
            <tr>
                <td>{{ $record->code }}</td>
                <td>{{ $record->name }}</td>
                <td class="text-end">
                    <a href="{{ route('item-sub-groups.edit', $record) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.edit') }}</a>
                    <form method="POST" action="{{ route('item-sub-groups.destroy', $record) }}" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center text-muted">{{ __('messages.no_records') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
