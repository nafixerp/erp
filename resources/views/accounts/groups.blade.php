@extends('layouts.app')
@section('title', 'Account Groups')
@section('page-title', 'Account Groups')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Account Groups</div>
            <div class="card-body">
                @foreach($groups as $group)
                <div class="mb-2">
                    <strong>{{ $group->name }}</strong>
                    <span class="badge bg-info">{{ $group->bsGroup->name ?? '-' }}</span>
                    <span class="badge bg-secondary">{{ $group->type ?? '-' }}</span>
                    @if($group->children->count())
                    <ul class="list-unstyled ms-3 mt-1">
                        @foreach($group->children as $child)
                        <li>- {{ $child->name }} <span class="badge bg-secondary small">{{ $child->type ?? '-' }}</span></li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Add New Group</div>
            <div class="card-body">
                <form method="POST" action="{{ route('accounts.groups.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Balance Sheet Group</label>
                        <select name="bs_group_id" class="form-select" required>
                            @foreach($bsGroups as $bg)
                                <option value="{{ $bg->id }}">{{ $bg->name }} ({{ $bg->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Parent Group</label>
                        <select name="parent_id" class="form-select">
                            <option value="">None (Top Level)</option>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <input type="text" name="type" class="form-control" placeholder="e.g., Sundry Debtors, Bank">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Add Group</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
