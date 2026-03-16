@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Today's Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card blue p-3">
            <div class="text-muted small">Today's Sales</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_sales, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card orange p-3">
            <div class="text-muted small">Today's Purchases</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_purchases, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card green p-3">
            <div class="text-muted small">Today's Receipts</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_collections, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card red p-3">
            <div class="text-muted small">Today's Payments</div>
            <div class="fs-4 fw-bold amount">{{ number_format($today_payments, 2) }}</div>
        </div>
    </div>
</div>

{{-- Monthly Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Month Sales</div>
            <div class="fs-5 fw-bold">{{ number_format($month_sales, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Month Purchases</div>
            <div class="fs-5 fw-bold">{{ number_format($month_purchases, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Customers</div>
            <div class="fs-5 fw-bold">{{ $total_customers }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Items</div>
            <div class="fs-5 fw-bold">{{ $total_items }}</div>
        </div>
    </div>
</div>

{{-- Quick Action Buttons --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card p-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>New Sale</a>
                <a href="{{ route('purchases.create') }}" class="btn btn-info btn-sm text-white"><i class="bi bi-plus-circle me-1"></i>New Purchase</a>
                <a href="{{ route('collections.create') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-circle me-1"></i>New Receipt</a>
                <a href="{{ route('payments.create') }}" class="btn btn-warning btn-sm"><i class="bi bi-plus-circle me-1"></i>New Payment</a>
                <a href="{{ route('clients.create') }}" class="btn btn-secondary btn-sm"><i class="bi bi-person-plus me-1"></i>New Client</a>
                <a href="{{ route('items.create') }}" class="btn btn-dark btn-sm"><i class="bi bi-box-seam me-1"></i>New Item</a>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-bold">Monthly Sales vs Purchases (Last 6 Months)</div>
            <div class="card-body">
                <canvas id="monthlyChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-bold">Revenue vs Expenses</div>
            <div class="card-body">
                <canvas id="revenueExpenseChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Pending Orders & Outstanding --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center border-warning">
            <div class="text-muted small">Pending Sales Orders</div>
            <div class="fs-4 fw-bold text-warning">{{ $pending_orders['sales'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center border-info">
            <div class="text-muted small">Pending Purchase Orders</div>
            <div class="fs-4 fw-bold text-info">{{ $pending_orders['purchases'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center border-success">
            <div class="text-muted small">Month Collections</div>
            <div class="fs-4 fw-bold text-success">{{ number_format($month_collections, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center border-danger">
            <div class="text-muted small">Month Payments</div>
            <div class="fs-4 fw-bold text-danger">{{ number_format($month_payments, 2) }}</div>
        </div>
    </div>
</div>

{{-- Top Customers & Top Items --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Top 5 Customers (This Month)</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>#</th><th>Customer</th><th class="text-end">Invoices</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($top_customers as $i => $tc)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $tc->client->name ?? 'N/A' }}</td>
                            <td class="text-end">{{ $tc->total_invoices }}</td>
                            <td class="amount fw-bold">{{ number_format($tc->total_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No sales data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Top 5 Items by Sales</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>#</th><th>Item</th><th class="text-end">Qty</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($top_items as $i => $ti)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $ti->item->name ?? 'N/A' }}</td>
                            <td class="text-end">{{ number_format($ti->total_qty, 2) }}</td>
                            <td class="amount fw-bold">{{ number_format($ti->total_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No sales data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Outstanding Receivables --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span class="fw-bold">Outstanding Receivables</span>
                <a href="{{ route('reports.outstanding', ['type' => 'receivable']) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Client</th><th class="text-end">Balance</th><th>Type</th></tr></thead>
                    <tbody>
                        @forelse($top_receivables as $client)
                        <tr>
                            <td><a href="{{ route('clients.show', $client) }}">{{ $client->name }}</a></td>
                            <td class="amount fw-bold">{{ number_format($client->account->current_balance, 2) }}</td>
                            <td>{{ $client->account->balance_type }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No outstanding receivables</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Low Stock Items --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span class="fw-bold text-danger">Low Stock Items</span>
                <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-danger">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Item</th><th>Code</th><th class="text-end">Stock</th><th class="text-end">Reorder Level</th></tr></thead>
                    <tbody>
                        @forelse($low_stock_items as $item)
                        <tr class="table-warning">
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->code }}</td>
                            <td class="text-end text-danger fw-bold">{{ number_format($item->stocks_sum_quantity ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($item->reorder_level, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">All items adequately stocked</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Recent Sales & Purchases --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Recent Sales</span>
                <a href="{{ route('sales.create') }}" class="btn btn-sm btn-primary">New Sale</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Invoice</th><th>Client</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($recent_sales as $sale)
                        <tr>
                            <td>{{ $sale->date->format('d/m/Y') }}</td>
                            <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_no }}</a></td>
                            <td>{{ $sale->client->name ?? '-' }}</td>
                            <td class="amount">{{ number_format($sale->net_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No sales yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Recent Purchases</span>
                <a href="{{ route('purchases.create') }}" class="btn btn-sm btn-primary">New Purchase</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Invoice</th><th>Vendor</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($recent_purchases as $purchase)
                        <tr>
                            <td>{{ $purchase->date->format('d/m/Y') }}</td>
                            <td><a href="{{ route('purchases.show', $purchase) }}">{{ $purchase->invoice_no }}</a></td>
                            <td>{{ $purchase->client->name ?? '-' }}</td>
                            <td class="amount">{{ number_format($purchase->net_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No purchases yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Recent Activity Feed --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header fw-bold">Recent Activity</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Time</th><th>User</th><th>Module</th><th>Action</th><th>Description</th></tr></thead>
                    <tbody>
                        @forelse($recent_activities as $activity)
                        <tr>
                            <td class="text-muted small">{{ $activity->created_at->diffForHumans() }}</td>
                            <td>{{ $activity->user->name ?? 'System' }}</td>
                            <td><span class="badge bg-secondary">{{ $activity->module }}</span></td>
                            <td>{{ $activity->action }}</td>
                            <td>{{ $activity->description }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No recent activity</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Sales vs Purchases Bar Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: @json($monthly_chart_data['labels']),
            datasets: [
                {
                    label: 'Sales',
                    data: @json($monthly_chart_data['sales']),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Purchases',
                    data: @json($monthly_chart_data['purchases']),
                    backgroundColor: 'rgba(255, 159, 64, 0.7)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + Number(context.raw).toLocaleString(undefined, {minimumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });

    // Revenue vs Expenses Pie Chart
    const pieCtx = document.getElementById('revenueExpenseChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Sales', 'Purchases', 'Collections', 'Payments'],
            datasets: [{
                data: [
                    {{ $month_sales }},
                    {{ $month_purchases }},
                    {{ $month_collections }},
                    {{ $month_payments }}
                ],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 99, 132, 0.8)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + Number(context.raw).toLocaleString(undefined, {minimumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
