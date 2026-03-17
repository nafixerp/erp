@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Notifications</span>
        @if($notifications->where('is_read', false)->count() > 0)
        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-check-all"></i> Mark All as Read</button>
        </form>
        @endif
    </div>
    <div class="card-body p-0">
        @forelse($notifications as $notification)
        <div class="d-flex align-items-start p-3 border-bottom {{ !$notification->is_read ? 'bg-light' : '' }}">
            <div class="me-3 mt-1">
                @php
                    $iconMap = [
                        'sale' => 'bi-receipt text-success',
                        'purchase' => 'bi-cart text-primary',
                        'payment' => 'bi-wallet2 text-info',
                        'collection' => 'bi-cash-stack text-success',
                        'stock' => 'bi-box text-warning',
                        'alert' => 'bi-exclamation-triangle text-danger',
                        'system' => 'bi-gear text-secondary',
                    ];
                    $icon = $iconMap[$notification->type] ?? 'bi-bell text-primary';
                @endphp
                <i class="bi {{ $icon }} fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1 {{ !$notification->is_read ? 'fw-bold' : '' }}">{{ $notification->title }}</h6>
                        <p class="mb-1 text-muted small">{{ $notification->message }}</p>
                        <small class="text-muted"><i class="bi bi-clock"></i> {{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    @if(!$notification->is_read)
                    <form action="{{ route('notifications.mark-read', $notification) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary" title="Mark as Read"><i class="bi bi-check"></i></button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
            No notifications
        </div>
        @endforelse
    </div>
</div>

@if($notifications->hasPages())
<div class="mt-3">
    {{ $notifications->links() }}
</div>
@endif
@endsection
