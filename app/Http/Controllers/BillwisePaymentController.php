<?php

namespace App\Http\Controllers;

use App\Models\BillwiseEntry;
use App\Models\BillwiseAllocation;
use App\Models\Client;
use App\Models\Account;
use App\Models\Purchase;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillwisePaymentController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = BillwiseEntry::with('client')->where('type', 'payment');
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $entries = $query->orderByDesc('date')->paginate(25);
        return view('billwise.payment_index', compact('entries'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'customer')->orderBy('name')->get();
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('billwise.payment_create', compact('clients', 'accounts'));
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
                'type' => 'payment',
                'date' => $request->date,
                'client_id' => $request->client_id,
                'receipt_no' => 'BWP-' . str_pad(BillwiseEntry::where('type', 'payment')->count() + 1, 6, '0', STR_PAD_LEFT),
                'total_amount' => $totalAmount,
                'payment_mode' => $request->payment_mode ?? 'cash',
                'account_id' => $request->account_id,
                'narration' => $request->narration,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->allocations as $alloc) {
                if (($alloc['allocated_amount'] ?? 0) > 0) {
                    BillwiseAllocation::create(array_merge($alloc, ['billwise_entry_id' => $entry->id]));

                    $purchase = Purchase::where('invoice_no', $alloc['bill_no'])->first();
                    if ($purchase) {
                        $purchase->paid_amount += $alloc['allocated_amount'];
                        $purchase->balance_amount = $purchase->net_amount - $purchase->paid_amount;
                        $purchase->save();
                    }
                }
            }

            $client = Client::find($request->client_id);
            $cashBankId = $request->account_id ?: $this->accountingService->getSystemAccount('cash')?->id;

            if ($cashBankId && $client->account_id) {
                $this->accountingService->createJournalEntry([
                    'date' => $request->date,
                    'voucher_type' => 'Payment',
                    'voucher_no' => $entry->receipt_no,
                    'narration' => "Billwise payment to {$client->name}",
                    'ref_type' => 'billwise',
                    'ref_id' => $entry->id,
                ], [
                    ['account_id' => $client->account_id, 'debit' => $totalAmount, 'credit' => 0],
                    ['account_id' => $cashBankId, 'debit' => 0, 'credit' => $totalAmount],
                ]);
            }

            return $entry;
        });

        return redirect()->route('billwise-payments.index')->with('success', __('messages.created'));
    }

    public function show(BillwiseEntry $billwisePayment)
    {
        $billwisePayment->load('client', 'account', 'allocations');
        return view('billwise.payment_show', ['entry' => $billwisePayment]);
    }
}
