<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Collection;
use App\Models\Payment;
use App\Models\Client;
use App\Models\Item;
use App\Models\SaleItem;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $data = [
            'today_sales' => Sale::where('date', $today)->where('status', '!=', 'cancelled')->sum('net_amount'),
            'today_purchases' => Purchase::where('date', $today)->where('status', '!=', 'cancelled')->sum('net_amount'),
            'today_collections' => Collection::where('date', $today)->where('status', 'confirmed')->sum('amount'),
            'today_payments' => Payment::where('date', $today)->where('status', 'confirmed')->sum('amount'),

            'month_sales' => Sale::whereBetween('date', [$monthStart, $monthEnd])->where('status', '!=', 'cancelled')->sum('net_amount'),
            'month_purchases' => Purchase::whereBetween('date', [$monthStart, $monthEnd])->where('status', '!=', 'cancelled')->sum('net_amount'),
            'month_collections' => Collection::whereBetween('date', [$monthStart, $monthEnd])->where('status', 'confirmed')->sum('amount'),
            'month_payments' => Payment::whereBetween('date', [$monthStart, $monthEnd])->where('status', 'confirmed')->sum('amount'),

            'total_customers' => Client::where('type', '!=', 'vendor')->where('active', true)->count(),
            'total_vendors' => Client::where('type', '!=', 'customer')->where('active', true)->count(),
            'total_items' => Item::where('active', true)->count(),

            'recent_sales' => Sale::with('client')->where('status', '!=', 'cancelled')
                ->orderByDesc('date')->orderByDesc('id')->limit(10)->get(),
            'recent_purchases' => Purchase::with('client')->where('status', '!=', 'cancelled')
                ->orderByDesc('date')->orderByDesc('id')->limit(10)->get(),

            'top_receivables' => Client::where('type', '!=', 'vendor')
                ->whereHas('account', fn($q) => $q->where('current_balance', '>', 0)->where('balance_type', 'Dr'))
                ->with('account')
                ->limit(10)->get(),

            // Monthly chart data - last 6 months sales and purchase totals
            'monthly_chart_data' => $this->getMonthlyChartData(),

            // Top 5 customers by sales amount (current month)
            'top_customers' => $this->getTopCustomers($monthStart, $monthEnd),

            // Top 5 items by sales quantity (current month)
            'top_items' => $this->getTopItems($monthStart, $monthEnd),

            // Pending orders count
            'pending_orders' => [
                'sales' => Sale::where('status', 'pending')->count(),
                'purchases' => Purchase::where('status', 'pending')->count(),
            ],

            // Low stock items (below reorder level)
            'low_stock_items' => $this->getLowStockItems(),

            // Recent activity log entries
            'recent_activities' => ActivityLog::with('user')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get(),
        ];

        return view('dashboard', $data);
    }

    private function getMonthlyChartData(): array
    {
        $months = [];
        $salesData = [];
        $purchaseData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $start = $date->copy()->startOfMonth()->toDateString();
            $end = $date->copy()->endOfMonth()->toDateString();

            $months[] = $date->format('M Y');
            $salesData[] = round(Sale::whereBetween('date', [$start, $end])->where('status', '!=', 'cancelled')->sum('net_amount'), 2);
            $purchaseData[] = round(Purchase::whereBetween('date', [$start, $end])->where('status', '!=', 'cancelled')->sum('net_amount'), 2);
        }

        return [
            'labels' => $months,
            'sales' => $salesData,
            'purchases' => $purchaseData,
        ];
    }

    private function getTopCustomers(string $monthStart, string $monthEnd): \Illuminate\Support\Collection
    {
        return Sale::whereBetween('date', [$monthStart, $monthEnd])
            ->where('status', '!=', 'cancelled')
            ->with('client')
            ->selectRaw('client_id, SUM(net_amount) as total_amount, COUNT(*) as total_invoices')
            ->groupBy('client_id')
            ->orderByDesc('total_amount')
            ->limit(5)
            ->get();
    }

    private function getTopItems(string $monthStart, string $monthEnd): \Illuminate\Support\Collection
    {
        return SaleItem::whereHas('sale', fn($q) => $q->whereBetween('date', [$monthStart, $monthEnd])->where('status', '!=', 'cancelled'))
            ->with('item')
            ->selectRaw('item_id, SUM(quantity) as total_qty, SUM(amount) as total_amount')
            ->groupBy('item_id')
            ->orderByDesc('total_amount')
            ->limit(5)
            ->get();
    }

    private function getLowStockItems(): \Illuminate\Support\Collection
    {
        return Item::where('active', true)
            ->where('reorder_level', '>', 0)
            ->withSum('stocks', 'quantity')
            ->get()
            ->filter(fn($item) => ($item->stocks_sum_quantity ?? 0) < $item->reorder_level)
            ->take(10);
    }
}
