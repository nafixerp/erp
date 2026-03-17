@extends('layouts.app')
@section('title', __('messages.purchase_return_register'))
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">{{ __('messages.purchase_return_register') }}</h5></div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            @if(isset($items) && $items instanceof \Illuminate\Database\Eloquent\Collection && Route::currentRouteName() === 'reports.stock_period_ledger')
            <div class="col-md-3"><select name="item_id" class="form-select form-select-sm"><option value="">{{ __('messages.select_item') }}</option>@foreach($items as $i)<option value="{{ $i->id }}" {{ request('item_id')==$i->id?'selected':'' }}>{{ $i->name }}</option>@endforeach</select></div>
            @endif
            @if(isset($accounts) && Route::currentRouteName() === 'reports.account_ledger')
            <div class="col-md-3"><select name="account_id" class="form-select form-select-sm"><option value="">{{ __('messages.select_account') }}</option>@foreach($accounts as $a)<option value="{{ $a->id }}" {{ request('account_id')==$a->id?'selected':'' }}>{{ $a->name }}</option>@endforeach</select></div>
            @endif
            @if(Route::currentRouteName() === 'reports.cash_book')
            <div class="col-md-2"><select name="form" class="form-select form-select-sm">@for($i=1;$i<=4;$i++)<option value="{{ $i }}" {{ (request('form',1)==$i)?'selected':'' }}>Form {{ $i }}</option>@endfor</select></div>
            @endif
            @if(Route::currentRouteName() === 'reports.monthly_sales')
            <div class="col-md-2"><input type="number" name="year" value="{{ $year ?? now()->year }}" class="form-control form-control-sm" placeholder="Year"></div>
            @else
            <div class="col-md-2"><input type="date" name="from_date" value="{{ $fromDate ?? request('from_date') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to_date" value="{{ $toDate ?? request('to_date') }}" class="form-control form-control-sm"></div>
            @endif
            <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ __('messages.generate') }}</button></div>
        </form>

        @if(isset($sales) && $sales->count())
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.invoice') }}</th><th>{{ __('messages.client') }}</th><th class="text-end">{{ __('messages.taxable') }}</th><th class="text-end">{{ __('messages.tax') }}</th><th class="text-end">{{ __('messages.total') }}</th></tr></thead>
            <tbody>
            @foreach($sales as $s)
            <tr><td>{{ $s->date->format('d/m/Y') }}</td><td>{{ $s->invoice_no ?? $s->return_no ?? '' }}</td><td>{{ $s->client->name ?? '' }}</td><td class="text-end">{{ number_format($s->taxable_amount, 2) }}</td><td class="text-end">{{ number_format($s->sgst_amount + $s->cgst_amount + $s->igst_amount, 2) }}</td><td class="text-end">{{ number_format($s->net_amount ?? $s->total_amount, 2) }}</td></tr>
            @endforeach
            </tbody>
            @if(isset($summary))<tfoot><tr class="fw-bold"><td colspan="3">{{ __('messages.total') }} ({{ $summary['count'] ?? 0 }})</td><td class="text-end">{{ number_format($summary['taxable'] ?? 0, 2) }}</td><td class="text-end">{{ number_format($summary['tax'] ?? 0, 2) }}</td><td class="text-end">{{ number_format($summary['total'] ?? 0, 2) }}</td></tr></tfoot>@endif
        </table>
        @endif

        @if(isset($register) && $register->count())
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.invoice') }}</th><th>{{ __('messages.client') }}</th><th>{{ __('messages.bill_type') }}</th><th class="text-end">{{ __('messages.amount') }}</th><th class="text-end">{{ __('messages.balance') }}</th></tr></thead>
            <tbody>@foreach($register as $r)<tr><td>{{ $r->date->format('d/m/Y') }}</td><td>{{ $r->invoice_no }}</td><td>{{ $r->client->name }}</td><td>{{ $r->billType?->name ?? '-' }}</td><td class="text-end">{{ number_format($r->net_amount, 2) }}</td><td class="text-end">{{ number_format($r->balance_amount, 2) }}</td></tr>@endforeach</tbody>
        </table>
        @endif

        @if(isset($returns) && $returns->count())
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.return_no') }}</th><th>{{ __('messages.client') }}</th><th class="text-end">{{ __('messages.amount') }}</th></tr></thead>
            <tbody>@foreach($returns as $r)<tr><td>{{ $r->date->format('d/m/Y') }}</td><td>{{ $r->return_no }}</td><td>{{ $r->client->name }}</td><td class="text-end">{{ number_format($r->net_amount ?? $r->total_amount, 2) }}</td></tr>@endforeach</tbody>
            <tfoot><tr class="fw-bold"><td colspan="3">{{ __('messages.total') }}</td><td class="text-end">{{ number_format($returns->sum('net_amount') ?: $returns->sum('total_amount'), 2) }}</td></tr></tfoot>
        </table>
        @endif

        @if(isset($monthly))
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.month') }}</th><th class="text-end">{{ __('messages.count') }}</th><th class="text-end">{{ __('messages.taxable') }}</th><th class="text-end">{{ __('messages.total') }}</th></tr></thead>
            <tbody>@for($m=1;$m<=12;$m++)<tr><td>{{ date('F', mktime(0,0,0,$m,1)) }}</td><td class="text-end">{{ $monthly[$m]->count ?? 0 }}</td><td class="text-end">{{ number_format($monthly[$m]->taxable ?? 0, 2) }}</td><td class="text-end">{{ number_format($monthly[$m]->total ?? 0, 2) }}</td></tr>@endfor</tbody>
        </table>
        @endif

        @if(isset($items) && !($items instanceof \Illuminate\Database\Eloquent\Collection))
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.item') }}</th><th>{{ __('messages.group') }}</th><th class="text-end">{{ __('messages.qty') }}</th><th class="text-end">{{ __('messages.weight') }}</th><th class="text-end">{{ __('messages.value') }}</th></tr></thead>
            <tbody>@foreach($items as $i)<tr><td>{{ $i['item']->name }}</td><td>{{ $i['group'] }}</td><td class="text-end">{{ number_format($i['qty'], 3) }}</td><td class="text-end">{{ number_format($i['weight'] ?? 0, 3) }}</td><td class="text-end">{{ number_format($i['value'], 2) }}</td></tr>@endforeach</tbody>
            <tfoot><tr class="fw-bold"><td colspan="2">{{ __('messages.total') }}</td><td class="text-end">{{ number_format($items->sum('qty'), 3) }}</td><td class="text-end">{{ number_format($items->sum('weight'), 3) }}</td><td class="text-end">{{ number_format($items->sum('value'), 2) }}</td></tr></tfoot>
        </table>
        @endif

        @if(isset($ledger) && is_array($ledger) && !empty($ledger))
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <tr><th>{{ __('messages.item') }}</th><td colspan="5">{{ $ledger['item']->name }}</td></tr>
                <tr><th></th><th class="text-end">{{ __('messages.qty') }}</th><th class="text-end">{{ __('messages.weight') }}</th></tr>
                <tr><td>{{ __('messages.opening') }}</td><td class="text-end">{{ number_format($ledger['opening_qty'], 3) }}</td><td class="text-end">{{ number_format($ledger['opening_weight'], 3) }}</td></tr>
                <tr><td>{{ __('messages.received') }}</td><td class="text-end">{{ number_format($ledger['received_qty'], 3) }}</td><td class="text-end">{{ number_format($ledger['received_weight'], 3) }}</td></tr>
                <tr><td>{{ __('messages.issued') }}</td><td class="text-end">{{ number_format($ledger['issued_qty'], 3) }}</td><td class="text-end">{{ number_format($ledger['issued_weight'], 3) }}</td></tr>
                <tr class="fw-bold"><td>{{ __('messages.closing') }}</td><td class="text-end">{{ number_format($ledger['closing_qty'], 3) }}</td><td class="text-end">{{ number_format($ledger['closing_weight'], 3) }}</td></tr>
            </table>
        </div>
        @endif

        @if(isset($statement))
        <div class="row g-3">
            <div class="col-md-6">
                <table class="table table-sm table-bordered">
                    <tr class="table-success"><th colspan="2">{{ __('messages.inflow') }}</th></tr>
                    <tr><td>{{ __('messages.cash_sales') }}</td><td class="text-end">{{ number_format($statement['sales_cash'], 2) }}</td></tr>
                    <tr><td>{{ __('messages.collections') }}</td><td class="text-end">{{ number_format($statement['collections_total'], 2) }}</td></tr>
                    <tr class="fw-bold"><td>{{ __('messages.total_inflow') }}</td><td class="text-end">{{ number_format($statement['sales_cash'] + $statement['collections_total'], 2) }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-bordered">
                    <tr class="table-danger"><th colspan="2">{{ __('messages.outflow') }}</th></tr>
                    <tr><td>{{ __('messages.payments') }}</td><td class="text-end">{{ number_format($statement['payments_total'], 2) }}</td></tr>
                    <tr class="fw-bold"><td>{{ __('messages.net_cash') }}</td><td class="text-end">{{ number_format($statement['net_cash'], 2) }}</td></tr>
                </table>
            </div>
        </div>
        @if(isset($daybook) && $daybook->count())
        <h6 class="mt-3">{{ __('messages.daybook_entries') }}</h6>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.voucher') }}</th><th>{{ __('messages.account') }}</th><th class="text-end">{{ __('messages.debit') }}</th><th class="text-end">{{ __('messages.credit') }}</th><th>{{ __('messages.narration') }}</th></tr></thead>
            <tbody>@foreach($daybook as $d)<tr><td>{{ $d->voucher_type }}-{{ $d->voucher_no }}</td><td>{{ $d->account->name ?? '' }}</td><td class="text-end">{{ $d->debit > 0 ? number_format($d->debit, 2) : '' }}</td><td class="text-end">{{ $d->credit > 0 ? number_format($d->credit, 2) : '' }}</td><td>{{ $d->narration }}</td></tr>@endforeach</tbody>
        </table>
        @endif
        @endif

        @if(isset($entries) && $entries->count() && isset($form))
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.voucher') }}</th><th>{{ __('messages.narration') }}</th><th class="text-end">{{ __('messages.debit') }}</th><th class="text-end">{{ __('messages.credit') }}</th><th class="text-end">{{ __('messages.balance') }}</th></tr></thead>
            <tbody>@foreach($entries as $e)<tr><td>{{ $e->date->format('d/m/Y') }}</td><td>{{ $e->voucher_type }}-{{ $e->voucher_no }}</td><td>{{ $e->narration }}</td><td class="text-end">{{ $e->debit > 0 ? number_format($e->debit, 2) : '' }}</td><td class="text-end">{{ $e->credit > 0 ? number_format($e->credit, 2) : '' }}</td><td class="text-end">{{ number_format($e->running_balance ?? 0, 2) }}</td></tr>@endforeach</tbody>
        </table>
        @endif

        @if(isset($entries) && $entries->count() && isset($account))
        <h6>{{ __('messages.ledger_for') }}: {{ $account->name }}</h6>
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.voucher') }}</th><th>{{ __('messages.narration') }}</th><th class="text-end">{{ __('messages.debit') }}</th><th class="text-end">{{ __('messages.credit') }}</th><th class="text-end">{{ __('messages.balance') }}</th></tr></thead>
            <tbody>@foreach($entries as $e)<tr><td>{{ $e->date->format('d/m/Y') }}</td><td>{{ $e->voucher_type }}-{{ $e->voucher_no }}</td><td>{{ $e->narration }}</td><td class="text-end">{{ $e->debit > 0 ? number_format($e->debit, 2) : '' }}</td><td class="text-end">{{ $e->credit > 0 ? number_format($e->credit, 2) : '' }}</td><td class="text-end">{{ number_format($e->running_balance ?? 0, 2) }} {{ $e->balance_type ?? '' }}</td></tr>@endforeach</tbody>
        </table>
        @endif

        @if(isset($analysis) && $analysis->count())
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.item') }}</th><th class="text-end">{{ __('messages.qty_sold') }}</th><th class="text-end">{{ __('messages.sale_amount') }}</th><th class="text-end">{{ __('messages.cost') }}</th><th class="text-end">{{ __('messages.profit') }}</th><th class="text-end">{{ __('messages.margin') }} %</th></tr></thead>
            <tbody>@foreach($analysis as $a)<tr><td>{{ $a['item']->name }}</td><td class="text-end">{{ number_format($a['sold_qty'], 3) }}</td><td class="text-end">{{ number_format($a['sale_amount'], 2) }}</td><td class="text-end">{{ number_format($a['cost_amount'], 2) }}</td><td class="text-end {{ $a['profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($a['profit'], 2) }}</td><td class="text-end">{{ $a['margin'] }}%</td></tr>@endforeach</tbody>
            <tfoot><tr class="fw-bold"><td>{{ __('messages.total') }}</td><td></td><td class="text-end">{{ number_format($analysis->sum('sale_amount'), 2) }}</td><td class="text-end">{{ number_format($analysis->sum('cost_amount'), 2) }}</td><td class="text-end">{{ number_format($analysis->sum('profit'), 2) }}</td><td></td></tr></tfoot>
        </table>
        @endif

        @if(isset($orders) && $orders->count())
        <table class="table table-sm table-hover">
            <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.order_no') }}</th><th>{{ __('messages.client') }}</th><th>{{ __('messages.status') }}</th><th class="text-end">{{ __('messages.amount') }}</th></tr></thead>
            <tbody>@foreach($orders as $o)<tr><td>{{ $o->date->format('d/m/Y') }}</td><td>{{ $o->order_no }}</td><td>{{ $o->client->name }}</td><td><span class="badge bg-{{ $o->status=='completed'?'success':($o->status=='cancelled'?'danger':'warning') }}">{{ $o->status }}</span></td><td class="text-end">{{ number_format($o->total_amount, 2) }}</td></tr>@endforeach</tbody>
        </table>
        @endif
    </div>
</div>
@endsection
