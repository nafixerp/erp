@extends('layouts.app')
@section('title', 'Expense Categories')
@section('page-title', 'Expense Categories')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Expense Categories</span>
        <a href="{{ route('expense-categories.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Category</a>
    </div>
    <div class="card-body">
        <table class="table table-sm table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Linked Account</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->account->name ?? '-' }}</td>
                    <td><span class="badge bg-{{ $cat->active ? 'success' : 'secondary' }}">{{ $cat->active ? 'Active' : 'Inactive' }}</span></td>
                    <td><a href="{{ route('expense-categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No categories found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
