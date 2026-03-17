@extends('layouts.app')
@section('title', __('messages.create'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.create') }} - {{ __('messages.item_sub_groups') }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('item-sub-groups.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">{{ __('messages.code') }} *</label><input type="text" name="code" value="{{ old('code') }}" class="form-control form-control-sm" required></div>
                <div class="col-md-4"><label class="form-label">{{ __('messages.name') }} *</label><input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-sm" required></div>
            </div>
            <div class="mt-3"><button class="btn btn-primary btn-sm">{{ __('messages.save') }}</button> <a href="{{ route('item-sub-groups.index') }}" class="btn btn-secondary btn-sm">{{ __('messages.cancel') }}</a></div>
        </form>
    </div>
</div>
@endsection
