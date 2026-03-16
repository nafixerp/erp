@extends('layouts.app')
@section('title', 'Delivery Challans')
@section('page-title', 'Delivery Challans')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Delivery Challans</span>
        <a href="{{ route('delivery-challans.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> New Challan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Challan No</th>
                        <th>Client</th>
                        <th>Place</th>
                        <th>Vehicle No</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($challans as $challan)
                    <tr>
                        <td>{{ $challan->date->format('d/m/Y') }}</td>
                        <td><a href="{{ route('delivery-challans.show', $challan) }}">{{ $challan->challan_no }}</a></td>
                        <td>{{ $challan->client->name ?? '-' }}</td>
                        <td>{{ $challan->place->name ?? '-' }}</td>
                        <td>{{ $challan->vehicle_no ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $challan->status === 'delivered' ? 'success' : ($challan->status === 'in_transit' ? 'warning' : ($challan->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $challan->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('delivery-challans.show', $challan) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <form action="{{ route('delivery-challans.destroy', $challan) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this challan?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No delivery challans found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $challans->links() }}
    </div>
</div>
@endsection
