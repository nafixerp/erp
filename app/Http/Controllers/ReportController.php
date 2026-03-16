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
}
