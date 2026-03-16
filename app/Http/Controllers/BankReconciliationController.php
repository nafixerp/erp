<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountGroup;
use App\Models\BankReconciliation;
use App\Models\BankReconciliationItem;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankReconciliationController extends Controller
{
    public function index(Request $request)
    {
        $query = BankReconciliation::with('account');

        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        $reconciliations = $query->orderByDesc('statement_date')->orderByDesc('id')->paginate(25);

        $bankAccounts = Account::whereHas('group', function ($q) {
            $q->where('name', 'LIKE', '%Bank%');
        })->where('active', true)->orderBy('name')->get();

        return view('bank-reconciliations.index', compact('reconciliations', 'bankAccounts'));
    }

    public function create()
    {
        $bankAccounts = Account::whereHas('group', function ($q) {
            $q->where('name', 'LIKE', '%Bank%');
        })->where('active', true)->orderBy('name')->get();

        return view('bank-reconciliations.create', compact('bankAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'statement_date' => 'required|date',
            'statement_balance' => 'required|numeric',
        ]);

        $reconciliation = DB::transaction(function () use ($request) {
            // Calculate book balance from journal entries
            $account = Account::findOrFail($request->account_id);
            $debits = JournalEntry::where('account_id', $account->id)
                ->where('date', '<=', $request->statement_date)
                ->sum('debit');
            $credits = JournalEntry::where('account_id', $account->id)
                ->where('date', '<=', $request->statement_date)
                ->sum('credit');

            $openingSign = $account->opening_type === 'Dr' ? 1 : -1;
            $bookBalance = ($account->opening_balance * $openingSign) + $debits - $credits;

            $reconciliation = BankReconciliation::create([
                'account_id' => $request->account_id,
                'statement_date' => $request->statement_date,
                'statement_balance' => $request->statement_balance,
                'book_balance' => $bookBalance,
                'difference' => $request->statement_balance - $bookBalance,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            // Fetch unreconciled journal entries for this account
            $unreconciledEntries = JournalEntry::where('account_id', $request->account_id)
                ->where('date', '<=', $request->statement_date)
                ->whereNotIn('id', function ($q) {
                    $q->select('journal_entry_id')
                      ->from('bank_reconciliation_items')
                      ->where('is_reconciled', true);
                })
                ->orderBy('date')
                ->get();

            foreach ($unreconciledEntries as $entry) {
                BankReconciliationItem::create([
                    'reconciliation_id' => $reconciliation->id,
                    'journal_entry_id' => $entry->id,
                    'is_reconciled' => false,
                ]);
            }

            return $reconciliation;
        });

        return redirect()->route('bank-reconciliations.show', $reconciliation)
            ->with('success', 'Bank reconciliation created successfully.');
    }

    public function show(BankReconciliation $bankReconciliation)
    {
        $bankReconciliation->load('account', 'items.journalEntry.account');

        return view('bank-reconciliations.show', compact('bankReconciliation'));
    }

    public function reconcile(Request $request, BankReconciliation $bankReconciliation)
    {
        $request->validate([
            'reconciled_items' => 'nullable|array',
            'reconciled_items.*' => 'exists:bank_reconciliation_items,id',
        ]);

        DB::transaction(function () use ($request, $bankReconciliation) {
            $reconciledIds = $request->reconciled_items ?? [];

            // Update all items for this reconciliation
            foreach ($bankReconciliation->items as $item) {
                $isReconciled = in_array($item->id, $reconciledIds);
                $item->update([
                    'is_reconciled' => $isReconciled,
                    'clearance_date' => $isReconciled ? now()->toDateString() : null,
                ]);
            }

            // Recalculate difference
            $bankReconciliation->load('items.journalEntry');

            $unreconciledAmount = 0;
            foreach ($bankReconciliation->items as $item) {
                if (!$item->is_reconciled) {
                    $entry = $item->journalEntry;
                    $unreconciledAmount += ($entry->debit - $entry->credit);
                }
            }

            $adjustedBookBalance = $bankReconciliation->book_balance - $unreconciledAmount;
            $difference = $bankReconciliation->statement_balance - $adjustedBookBalance;

            $allReconciled = $bankReconciliation->items->every(fn($item) => $item->is_reconciled);

            $bankReconciliation->update([
                'difference' => $difference,
                'status' => $allReconciled ? 'completed' : 'draft',
            ]);
        });

        return redirect()->route('bank-reconciliations.show', $bankReconciliation)
            ->with('success', 'Reconciliation updated successfully.');
    }
}
