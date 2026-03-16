@extends('layouts.app')
@section('title', 'Balance Sheet')
@section('page-title', 'Balance Sheet')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-2"><input type="date" name="as_of_date" class="form-control form-control-sm" value="{{ $asOfDate }}"></div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary">Generate</button></div>
        </form>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Liabilities & Equity</h6>
                @foreach(['Liability', 'Equity'] as $type)
                    @if(!empty($bs['data'][$type]))
                    <h6 class="text-muted mt-3">{{ $type }}</h6>
                    <table class="table table-sm">
                        @foreach($bs['data'][$type] as $item)
                        <tr>
                            <td>{{ $item['account']->name }} <small class="text-muted">({{ $item['group'] }})</small></td>
                            <td class="amount">{{ number_format($item['balance'], 2) }}</td>
                        </tr>
                        @endforeach
                    </table>
                    @endif
                @endforeach
                <div class="fw-bold fs-5 mt-2">Total: {{ number_format(abs(($bs['totals']['Liability'] ?? 0) + ($bs['totals']['Equity'] ?? 0)), 2) }}</div>
            </div>
            <div class="col-md-6">
                <h6>Assets</h6>
                @if(!empty($bs['data']['Asset']))
                <table class="table table-sm">
                    @foreach($bs['data']['Asset'] as $item)
                    <tr>
                        <td>{{ $item['account']->name }} <small class="text-muted">({{ $item['group'] }})</small></td>
                        <td class="amount">{{ number_format($item['balance'], 2) }}</td>
                    </tr>
                    @endforeach
                </table>
                @endif
                <div class="fw-bold fs-5 mt-2">Total: {{ number_format(abs($bs['totals']['Asset'] ?? 0), 2) }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
