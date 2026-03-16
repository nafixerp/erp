<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Collection;
use App\Models\Payment;
use App\Models\Client;
use App\Models\Item;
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
        ];

        return view('dashboard', $data);
    }
}
