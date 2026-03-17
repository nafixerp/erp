<?php

namespace App\Http\Controllers;

use App\Models\AccountTransfer;
use App\Models\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountTransferController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = AccountTransfer::with('fromAccount', 'toAccount');
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $transfers = $query->orderByDesc('date')->paginate(25);
        return view('account_transfers.index', compact('transfers'));
    }

    public function create()
    {
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('account_transfers.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'from_account_id' => 'required|exists:accounts,id',
            'to_account_id' => 'required|exists:accounts,id|different:from_account_id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request) {
            $transfer = AccountTransfer::create(array_merge($request->all(), [
                'doc_no' => 'TRF-' . str_pad(AccountTransfer::count() + 1, 6, '0', STR_PAD_LEFT),
                'created_by' => auth()->id(),
            ]));

            $this->accountingService->createJournalEntry([
                'date' => $request->date,
                'voucher_type' => 'Contra',
                'voucher_no' => $transfer->doc_no,
                'narration' => $request->narration ?? 'Account transfer',
                'ref_type' => 'transfer',
                'ref_id' => $transfer->id,
            ], [
                ['account_id' => $request->to_account_id, 'debit' => $request->amount, 'credit' => 0],
                ['account_id' => $request->from_account_id, 'debit' => 0, 'credit' => $request->amount],
            ]);
        });

        return redirect()->route('account-transfers.index')->with('success', __('messages.created'));
    }

    public function show(AccountTransfer $accountTransfer)
    {
        $accountTransfer->load('fromAccount', 'toAccount');
        return view('account_transfers.show', compact('accountTransfer'));
    }
}
