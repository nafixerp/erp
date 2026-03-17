@extends('layouts.app')
@section('title', 'Edit Sale ' . $sale->invoice_no)
@section('page-title', 'Edit Sales Invoice: ' . $sale->invoice_no)

@section('content')
<div class="alert alert-info">
    Edit functionality coming soon. For now, you can view the invoice details.
</div>
<a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-secondary">Back to Invoice</a>
@endsection
