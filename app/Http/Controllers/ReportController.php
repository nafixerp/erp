<?php

namespace App\Http\Controllers;

use App\Services\AccountingService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function trialBalance(Request $request)
    {
        $asOfDate = $request->as_of_date ?? now()->toDateString();
        $trialBalance = $this->accountingService->getTrialBalance($asOfDate);

        $totalDebit = array_sum(array_column($trialBalance, 'debit'));
        $totalCredit = array_sum(array_column($trialBalance, 'credit'));

        return view('reports.trial_balance', compact('trialBalance', 'asOfDate', 'totalDebit', 'totalCredit'));
    }

    public function profitAndLoss(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfYear()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $pnl = $this->accountingService->getProfitAndLoss($fromDate, $toDate);

        return view('reports.profit_loss', compact('pnl', 'fromDate', 'toDate'));
    }

    public function balanceSheet(Request $request)
    {
        $asOfDate = $request->as_of_date ?? now()->toDateString();
        $bs = $this->accountingService->getBalanceSheet($asOfDate);

        return view('reports.balance_sheet', compact('bs', 'asOfDate'));
    }

    public function salesReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $sales = \App\Models\Sale::with('client')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->get();

        $summary = [
            'total' => $sales->sum('net_amount'),
            'taxable' => $sales->sum('taxable_amount'),
            'sgst' => $sales->sum('sgst_amount'),
            'cgst' => $sales->sum('cgst_amount'),
            'igst' => $sales->sum('igst_amount'),
            'count' => $sales->count(),
        ];

        return view('reports.sales', compact('sales', 'summary', 'fromDate', 'toDate'));
    }

    public function purchaseReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $purchases = \App\Models\Purchase::with('client')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->get();

        $summary = [
            'total' => $purchases->sum('net_amount'),
            'taxable' => $purchases->sum('taxable_amount'),
            'sgst' => $purchases->sum('sgst_amount'),
            'cgst' => $purchases->sum('cgst_amount'),
            'igst' => $purchases->sum('igst_amount'),
            'count' => $purchases->count(),
        ];

        return view('reports.purchases', compact('purchases', 'summary', 'fromDate', 'toDate'));
    }

    public function gstReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $salesTax = \App\Models\Sale::whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('SUM(sgst_amount) as sgst, SUM(cgst_amount) as cgst, SUM(igst_amount) as igst, SUM(taxable_amount) as taxable')
            ->first();

        $purchaseTax = \App\Models\Purchase::whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('SUM(sgst_amount) as sgst, SUM(cgst_amount) as cgst, SUM(igst_amount) as igst, SUM(taxable_amount) as taxable')
            ->first();

        return view('reports.gst', compact('salesTax', 'purchaseTax', 'fromDate', 'toDate'));
    }

    public function outstandingReport(Request $request)
    {
        $type = $request->type ?? 'receivable';

        $clientType = $type === 'receivable' ? 'customer' : 'vendor';
        $balanceType = $type === 'receivable' ? 'Dr' : 'Cr';

        $clients = \App\Models\Client::with('account')
            ->where('type', '!=', ($type === 'receivable' ? 'vendor' : 'customer'))
            ->whereHas('account', fn($q) => $q->where('current_balance', '>', 0))
            ->orderBy('name')
            ->get();

        return view('reports.outstanding', compact('clients', 'type'));
    }

    public function agingReport(Request $request)
    {
        $type = $request->type ?? 'receivable';
        $asOfDate = $request->as_of_date ?? now()->toDateString();

        $clientType = $type === 'receivable' ? 'customer' : 'vendor';

        $clients = \App\Models\Client::with(['account'])
            ->where('type', '!=', ($type === 'receivable' ? 'vendor' : 'customer'))
            ->whereHas('account', fn($q) => $q->where('current_balance', '>', 0))
            ->orderBy('name')->get();

        $aging = [];
        foreach ($clients as $client) {
            if (!$client->account) continue;
            $balance = $client->account->current_balance;
            if ($balance <= 0) continue;

            // Get unpaid invoices
            $model = $type === 'receivable' ? \App\Models\Sale::class : \App\Models\Purchase::class;
            $invoices = $model::where('client_id', $client->id)
                ->where('balance_amount', '>', 0)
                ->where('status', '!=', 'cancelled')
                ->orderBy('date')->get();

            $current = 0; $days30 = 0; $days60 = 0; $days90 = 0; $over90 = 0;
            foreach ($invoices as $inv) {
                $daysDue = now()->diffInDays($inv->date);
                if ($daysDue <= 30) $current += $inv->balance_amount;
                elseif ($daysDue <= 60) $days30 += $inv->balance_amount;
                elseif ($daysDue <= 90) $days60 += $inv->balance_amount;
                elseif ($daysDue <= 120) $days90 += $inv->balance_amount;
                else $over90 += $inv->balance_amount;
            }

            $aging[] = [
                'client' => $client,
                'total' => $balance,
                'current' => $current,
                '1_30' => $days30,
                '31_60' => $days60,
                '61_90' => $days90,
                'over_90' => $over90,
            ];
        }

        return view('reports.aging', compact('aging', 'type', 'asOfDate'));
    }

    public function itemWiseReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();
        $type = $request->type ?? 'sales';

        if ($type === 'sales') {
            $items = \App\Models\SaleItem::with('item')
                ->whereHas('sale', fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled'))
                ->selectRaw('item_id, SUM(quantity) as total_qty, SUM(amount) as total_amount, SUM(taxable_amount) as total_taxable')
                ->groupBy('item_id')->get();
        } else {
            $items = \App\Models\PurchaseItem::with('item')
                ->whereHas('purchase', fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled'))
                ->selectRaw('item_id, SUM(quantity) as total_qty, SUM(amount) as total_amount, SUM(taxable_amount) as total_taxable')
                ->groupBy('item_id')->get();
        }

        return view('reports.item_wise', compact('items', 'type', 'fromDate', 'toDate'));
    }

    public function salesmanWiseReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $salesmen = \App\Models\Salesman::withCount(['sales' => fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled')])
            ->withSum(['sales' => fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled')], 'net_amount')
            ->get();

        return view('reports.salesman_wise', compact('salesmen', 'fromDate', 'toDate'));
    }

    public function vatReport(Request $request)
    {
        // Generic tax/VAT report (works for GST, VAT, or any tax system)
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $salesTax = \App\Models\Sale::whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('SUM(sgst_amount) as sgst, SUM(cgst_amount) as cgst, SUM(igst_amount) as igst, SUM(taxable_amount) as taxable, SUM(net_amount) as total, COUNT(*) as count')
            ->first();

        $purchaseTax = \App\Models\Purchase::whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->selectRaw('SUM(sgst_amount) as sgst, SUM(cgst_amount) as cgst, SUM(igst_amount) as igst, SUM(taxable_amount) as taxable, SUM(net_amount) as total, COUNT(*) as count')
            ->first();

        $outputTax = ($salesTax->sgst ?? 0) + ($salesTax->cgst ?? 0) + ($salesTax->igst ?? 0);
        $inputTax = ($purchaseTax->sgst ?? 0) + ($purchaseTax->cgst ?? 0) + ($purchaseTax->igst ?? 0);
        $netPayable = $outputTax - $inputTax;

        return view('reports.vat', compact('salesTax', 'purchaseTax', 'outputTax', 'inputTax', 'netPayable', 'fromDate', 'toDate'));
    }

    public function cashFlowReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $collections = \App\Models\Collection::whereBetween('date', [$fromDate, $toDate])->where('status', 'confirmed')->sum('amount');
        $payments = \App\Models\Payment::whereBetween('date', [$fromDate, $toDate])->where('status', 'confirmed')->sum('amount');
        $expenses = \App\Models\Expense::whereBetween('date', [$fromDate, $toDate])->where('status', 'approved')->sum('total_amount');

        $dailyFlow = \App\Models\JournalEntry::whereBetween('date', [$fromDate, $toDate])
            ->whereHas('account', function($q) {
                $q->whereHas('group', fn($g) => $g->where('name', 'LIKE', '%Cash%')->orWhere('name', 'LIKE', '%Bank%'));
            })
            ->selectRaw('date, SUM(debit) as inflow, SUM(credit) as outflow')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('reports.cash_flow', compact('collections', 'payments', 'expenses', 'dailyFlow', 'fromDate', 'toDate'));
    }

    // ===== NEW REPORTS =====

    /** Sales Book - detailed sales register */
    public function salesBook(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $sales = \App\Models\Sale::with('client', 'items.item')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')->orderBy('invoice_no')
            ->get();

        $summary = [
            'total' => $sales->sum('net_amount'),
            'taxable' => $sales->sum('taxable_amount'),
            'tax' => $sales->sum('sgst_amount') + $sales->sum('cgst_amount') + $sales->sum('igst_amount'),
            'discount' => $sales->sum('discount_amount'),
            'count' => $sales->count(),
        ];

        return view('reports.sales_book', compact('sales', 'summary', 'fromDate', 'toDate'));
    }

    /** Sales Register - summary by bill type/date */
    public function salesRegister(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $register = \App\Models\Sale::with('client', 'billType')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')->orderBy('invoice_no')
            ->get();

        return view('reports.sales_register', compact('register', 'fromDate', 'toDate'));
    }

    /** Sales Checklist */
    public function salesChecklist(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $sales = \App\Models\Sale::with('client')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->select('id', 'date', 'invoice_no', 'client_id', 'net_amount', 'received_amount', 'balance_amount', 'payment_mode')
            ->orderBy('invoice_no')
            ->get();

        return view('reports.sales_checklist', compact('sales', 'fromDate', 'toDate'));
    }

    /** Monthly Sales Summary */
    public function monthlySales(Request $request)
    {
        $year = $request->year ?? now()->year;

        $monthly = \App\Models\Sale::where('status', '!=', 'cancelled')
            ->whereYear('date', $year)
            ->selectRaw('MONTH(date) as month, COUNT(*) as count, SUM(net_amount) as total, SUM(taxable_amount) as taxable')
            ->groupByRaw('MONTH(date)')
            ->orderByRaw('MONTH(date)')
            ->get()
            ->keyBy('month');

        return view('reports.monthly_sales', compact('monthly', 'year'));
    }

    /** Purchase Book */
    public function purchaseBook(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $purchases = \App\Models\Purchase::with('client', 'items.item')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')->orderBy('invoice_no')
            ->get();

        $summary = [
            'total' => $purchases->sum('net_amount'),
            'taxable' => $purchases->sum('taxable_amount'),
            'tax' => $purchases->sum('sgst_amount') + $purchases->sum('cgst_amount') + $purchases->sum('igst_amount'),
            'count' => $purchases->count(),
        ];

        return view('reports.purchase_book', compact('purchases', 'summary', 'fromDate', 'toDate'));
    }

    /** Purchase Register */
    public function purchaseRegister(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $register = \App\Models\Purchase::with('client', 'billType')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')->orderBy('invoice_no')
            ->get();

        return view('reports.purchase_register', compact('register', 'fromDate', 'toDate'));
    }

    /** Purchase Return Register */
    public function purchaseReturnRegister(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $returns = \App\Models\PurchaseReturn::with('client')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->get();

        return view('reports.purchase_return_register', compact('returns', 'fromDate', 'toDate'));
    }

    /** Sales Return Register */
    public function salesReturnRegister(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $returns = \App\Models\SalesReturn::with('client')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->get();

        return view('reports.sales_return_register', compact('returns', 'fromDate', 'toDate'));
    }

    /** Stock Summary (Cost-wise) */
    public function stockSummaryCost(Request $request)
    {
        $items = \App\Models\Item::where('active', true)
            ->with('stocks', 'category', 'itemGroup')
            ->get()
            ->map(function ($item) {
                return [
                    'item' => $item,
                    'qty' => $item->stocks->sum('quantity'),
                    'weight' => $item->stocks->sum('weight'),
                    'value' => $item->stocks->sum('value'),
                    'group' => $item->itemGroup?->name ?? $item->category?->name ?? '-',
                ];
            })
            ->filter(fn($i) => $i['qty'] > 0 || $i['weight'] > 0);

        $grouping = $request->group_by ?? 'item';

        return view('reports.stock_summary_cost', compact('items', 'grouping'));
    }

    /** Stock Summary (Rate-wise) */
    public function stockSummaryRate(Request $request)
    {
        $items = \App\Models\Item::where('active', true)
            ->with('stocks', 'category', 'itemGroup')
            ->get()
            ->map(function ($item) {
                $qty = $item->stocks->sum('quantity');
                return [
                    'item' => $item,
                    'qty' => $qty,
                    'weight' => $item->stocks->sum('weight'),
                    'rate' => $item->retail_rate,
                    'value' => $qty * $item->retail_rate,
                    'group' => $item->itemGroup?->name ?? $item->category?->name ?? '-',
                ];
            })
            ->filter(fn($i) => $i['qty'] > 0 || $i['weight'] > 0);

        return view('reports.stock_summary_rate', compact('items'));
    }

    /** Stock Period Ledger */
    public function stockPeriodLedger(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();
        $itemId = $request->item_id;

        $items = \App\Models\Item::where('active', true)->orderBy('name')->get();
        $ledger = [];

        if ($itemId) {
            $item = \App\Models\Item::find($itemId);

            // Opening = stock at start of period
            $openingQty = $item->opening_stock;
            $openingWgt = $item->weight ?? 0;

            // Received (purchases in period)
            $received = \App\Models\PurchaseItem::whereHas('purchase', fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled'))
                ->where('item_id', $itemId)
                ->selectRaw('SUM(quantity) as qty, SUM(gross_weight) as wgt')
                ->first();

            // Issued (sales in period)
            $issued = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled'))
                ->where('item_id', $itemId)
                ->selectRaw('SUM(quantity) as qty, SUM(gross_weight) as wgt')
                ->first();

            $closingQty = $openingQty + ($received->qty ?? 0) - ($issued->qty ?? 0);
            $closingWgt = $openingWgt + ($received->wgt ?? 0) - ($issued->wgt ?? 0);

            $ledger = [
                'item' => $item,
                'opening_qty' => $openingQty,
                'opening_weight' => $openingWgt,
                'received_qty' => $received->qty ?? 0,
                'received_weight' => $received->wgt ?? 0,
                'issued_qty' => $issued->qty ?? 0,
                'issued_weight' => $issued->wgt ?? 0,
                'closing_qty' => $closingQty,
                'closing_weight' => $closingWgt,
            ];
        }

        return view('reports.stock_period_ledger', compact('items', 'ledger', 'fromDate', 'toDate', 'itemId'));
    }

    /** Daily Statement */
    public function dailyStatement(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        $sales = \App\Models\Sale::where('date', $date)->where('status', '!=', 'cancelled');
        $purchases = \App\Models\Purchase::where('date', $date)->where('status', '!=', 'cancelled');
        $collections = \App\Models\Collection::where('date', $date)->where('status', 'confirmed');
        $payments = \App\Models\Payment::where('date', $date)->where('status', 'confirmed');

        $statement = [
            'sales_count' => (clone $sales)->count(),
            'sales_total' => (clone $sales)->sum('net_amount'),
            'sales_cash' => (clone $sales)->where('payment_mode', 'cash')->sum('net_amount'),
            'sales_credit' => (clone $sales)->where('payment_mode', 'credit')->sum('net_amount'),
            'purchases_count' => (clone $purchases)->count(),
            'purchases_total' => (clone $purchases)->sum('net_amount'),
            'collections_count' => (clone $collections)->count(),
            'collections_total' => (clone $collections)->sum('amount'),
            'payments_count' => (clone $payments)->count(),
            'payments_total' => (clone $payments)->sum('amount'),
        ];

        $statement['net_cash'] = $statement['sales_cash'] + $statement['collections_total'] - $statement['payments_total'];

        // Daybook entries for the day
        $daybook = \App\Models\JournalEntry::where('date', $date)
            ->with('account')
            ->orderBy('voucher_type')->orderBy('voucher_no')
            ->get();

        return view('reports.daily_statement', compact('statement', 'daybook', 'date'));
    }

    /** Cash Book (4 forms as per GoldApp) */
    public function cashBook(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();
        $form = $request->form ?? '1';

        $cashAccount = $this->accountingService->getSystemAccount('cash');
        $entries = collect();

        if ($cashAccount) {
            $entries = \App\Models\JournalEntry::with('account')
                ->where('account_id', $cashAccount->id)
                ->whereBetween('date', [$fromDate, $toDate])
                ->orderBy('date')->orderBy('id')
                ->get();
        }

        // Running balance
        $balance = $cashAccount?->opening_balance ?? 0;
        $entries->each(function ($entry) use (&$balance) {
            $balance += $entry->debit - $entry->credit;
            $entry->running_balance = $balance;
        });

        return view('reports.cash_book', compact('entries', 'fromDate', 'toDate', 'form'));
    }

    /** Account Ledger (detailed) */
    public function accountLedger(Request $request)
    {
        $accountId = $request->account_id;
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $accounts = \App\Models\Account::where('active', true)->orderBy('name')->get();
        $entries = collect();
        $account = null;

        if ($accountId) {
            $account = \App\Models\Account::find($accountId);
            $entries = $this->accountingService->getLedger($accountId, $fromDate, $toDate);

            $balance = $account->opening_type === 'Dr' ? $account->opening_balance : -$account->opening_balance;
            $entries->each(function ($entry) use (&$balance) {
                $balance += $entry->debit - $entry->credit;
                $entry->running_balance = abs($balance);
                $entry->balance_type = $balance >= 0 ? 'Dr' : 'Cr';
            });
        }

        return view('reports.account_ledger', compact('accounts', 'entries', 'account', 'fromDate', 'toDate', 'accountId'));
    }

    /** TDS Report */
    public function tdsReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfYear()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $sales = \App\Models\Sale::with('client')
            ->whereBetween('date', [$fromDate, $toDate])
            ->where('tcs_amount', '>', 0)
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->get();

        $totalTcs = $sales->sum('tcs_amount');

        return view('reports.tds', compact('sales', 'totalTcs', 'fromDate', 'toDate'));
    }

    /** Delivery Status Report */
    public function deliveryStatus(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();
        $status = $request->status;

        $query = \App\Models\SalesOrder::with('client')
            ->whereBetween('date', [$fromDate, $toDate]);
        if ($status) $query->where('status', $status);

        $orders = $query->orderBy('date')->get();

        return view('reports.delivery_status', compact('orders', 'fromDate', 'toDate', 'status'));
    }

    /** Profit Analysis - Sales vs Purchase comparison */
    public function profitAnalysis(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfMonth()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $salesItems = \App\Models\SaleItem::with('item')
            ->whereHas('sale', fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled'))
            ->selectRaw('item_id, SUM(quantity) as sold_qty, SUM(taxable_amount) as sale_amount')
            ->groupBy('item_id')
            ->get();

        $purchaseItems = \App\Models\PurchaseItem::with('item')
            ->whereHas('purchase', fn($q) => $q->whereBetween('date', [$fromDate, $toDate])->where('status', '!=', 'cancelled'))
            ->selectRaw('item_id, AVG(rate) as avg_purchase_rate')
            ->groupBy('item_id')
            ->get()
            ->keyBy('item_id');

        $analysis = $salesItems->map(function ($si) use ($purchaseItems) {
            $avgCost = $purchaseItems[$si->item_id]->avg_purchase_rate ?? $si->item->purchase_rate;
            $costAmount = $si->sold_qty * $avgCost;
            return [
                'item' => $si->item,
                'sold_qty' => $si->sold_qty,
                'sale_amount' => $si->sale_amount,
                'cost_amount' => round($costAmount, 2),
                'profit' => round($si->sale_amount - $costAmount, 2),
                'margin' => $si->sale_amount > 0 ? round(($si->sale_amount - $costAmount) / $si->sale_amount * 100, 2) : 0,
            ];
        });

        return view('reports.profit_analysis', compact('analysis', 'fromDate', 'toDate'));
    }
}
