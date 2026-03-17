@extends('layouts.app')
@section('title', $barcode->barcode_no)
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">{{ $barcode->barcode_no }}</h5><span class="badge bg-{{ $barcode->status=='available'?'success':'secondary' }}">{{ $barcode->status }}</span></div>
    <div class="card-body">
        <table class="table table-sm">
            <tr><th width="200">{{ __('messages.item') }}</th><td>{{ $barcode->item_name }}</td></tr>
            <tr><th>{{ __('messages.purity') }}</th><td>{{ $barcode->purity_code ?? '-' }}</td></tr>
            <tr><th>{{ __('messages.gross_wt') }}</th><td>{{ number_format($barcode->gross_weight, 3) }}</td></tr>
            <tr><th>{{ __('messages.stone_wt') }}</th><td>{{ number_format($barcode->stone_weight, 3) }}</td></tr>
            <tr><th>{{ __('messages.net_wt') }}</th><td>{{ number_format($barcode->net_weight, 3) }}</td></tr>
            <tr><th>{{ __('messages.mc') }}</th><td>{{ number_format($barcode->mc, 2) }}</td></tr>
            <tr><th>{{ __('messages.touch') }}</th><td>{{ $barcode->touch }}</td></tr>
            <tr><th>{{ __('messages.rate') }}</th><td>{{ number_format($barcode->rate, 2) }}</td></tr>
            <tr><th>{{ __('messages.amount') }}</th><td class="fw-bold">{{ number_format($barcode->amount, 2) }}</td></tr>
            @if($barcode->sold_in_bill)<tr><th>{{ __('messages.sold_in') }}</th><td>{{ $barcode->sold_in_bill }} ({{ $barcode->sold_date?->format('d/m/Y') }})</td></tr>@endif
        </table>
    </div>
</div>
@endsection
