@extends('layouts.app')
@section('title', 'New User')
@section('page-title', 'Create User')

@section('content')
<div class="card">
    <div class="card-header">New User</div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        @foreach(['admin', 'manager', 'accountant', 'sales', 'inventory', 'viewer'] as $role)
                            <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" class="form-check-input" id="activeCheck" {{ old('active', 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activeCheck">Active</label>
                    </div>
                </div>
            </div>

            <hr>
            <h6>Permissions</h6>

            @php
                $modules = [
                    'Sales' => ['view', 'create', 'edit', 'delete'],
                    'Purchases' => ['view', 'create', 'edit', 'delete'],
                    'Accounts' => ['view', 'create', 'edit'],
                    'Inventory' => ['view', 'create', 'edit'],
                    'Reports' => ['view'],
                    'Settings' => ['manage'],
                    'Users' => ['manage'],
                ];
            @endphp

            <div class="row g-3">
                @foreach($modules as $module => $actions)
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header py-2">
                            <strong class="small">{{ $module }}</strong>
                        </div>
                        <div class="card-body py-2">
                            @foreach($actions as $action)
                            <div class="form-check">
                                <input type="checkbox" name="permissions[]" value="{{ strtolower($module) }}.{{ $action }}" class="form-check-input" id="perm_{{ strtolower($module) }}_{{ $action }}"
                                    {{ is_array(old('permissions')) && in_array(strtolower($module) . '.' . $action, old('permissions')) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="perm_{{ strtolower($module) }}_{{ $action }}">{{ ucfirst($action) }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Create User</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
