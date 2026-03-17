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
}
