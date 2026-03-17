<?php

namespace App\Http\Controllers;

use App\Models\BillwiseEntry;
use App\Models\BillwiseAllocation;
use App\Models\Client;
use App\Models\Account;
use App\Models\Sale;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillwiseReceiptController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = BillwiseEntry::with('client')->where('type', 'receipt');
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $entries = $query->orderByDesc('date')->paginate(25);
        return view('billwise.receipt_index', compact('entries'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'vendor')->orderBy('name')->get();
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('billwise.receipt_create', compact('clients', 'accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'allocations' => 'required|array|min:1',
        ]);

        $entry = DB::transaction(function () use ($request) {
            $totalAmount = collect($request->allocations)->sum('allocated_amount');

            $entry = BillwiseEntry::create([
                'type' => 'receipt',
                'date' => $request->date,
                'client_id' => $request->client_id,
                'receipt_no' => 'BWR-' . str_pad(BillwiseEntry::where('type', 'receipt')->count() + 1, 6, '0', STR_PAD_LEFT),
                'total_amount' => $totalAmount,
                'payment_mode' => $request->payment_mode ?? 'cash',
                'account_id' => $request->account_id,
                'cheque_no' => $request->cheque_no,
                'cheque_date' => $request->cheque_date,
                'narration' => $request->narration,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->allocations as $alloc) {
                if (($alloc['allocated_amount'] ?? 0) > 0) {
                    BillwiseAllocation::create(array_merge($alloc, ['billwise_entry_id' => $entry->id]));

                    // Update sale balance
                    $sale = Sale::where('invoice_no', $alloc['bill_no'])->first();
                    if ($sale) {
                        $sale->received_amount += $alloc['allocated_amount'];
                        $sale->balance_amount = $sale->net_amount - $sale->received_amount;
                        $sale->save();
                    }
                }
            }

            // Post to journal
            $client = Client::find($request->client_id);
            $cashBankId = $request->account_id ?: $this->accountingService->getSystemAccount('cash')?->id;

            if ($cashBankId && $client->account_id) {
                $this->accountingService->createJournalEntry([
                    'date' => $request->date,
                    'voucher_type' => 'Receipt',
                    'voucher_no' => $entry->receipt_no,
                    'narration' => "Billwise receipt from {$client->name}",
                    'ref_type' => 'billwise',
                    'ref_id' => $entry->id,
                ], [
                    ['account_id' => $cashBankId, 'debit' => $totalAmount, 'credit' => 0],
                    ['account_id' => $client->account_id, 'debit' => 0, 'credit' => $totalAmount],
                ]);
            }

            return $entry;
        });

        return redirect()->route('billwise-receipts.index')->with('success', __('messages.created'));
    }

    public function show(BillwiseEntry $billwiseReceipt)
    {
        $billwiseReceipt->load('client', 'account', 'allocations');
        return view('billwise.receipt_show', ['entry' => $billwiseReceipt]);
    }

    public function getClientBills(Client $client)
    {
        $bills = Sale::where('client_id', $client->id)
            ->where('balance_amount', '>', 0)
            ->where('status', 'confirmed')
            ->select('invoice_no', 'date', 'net_amount', 'received_amount', 'balance_amount')
            ->orderBy('date')
            ->get();
        return response()->json($bills);
    }
}
