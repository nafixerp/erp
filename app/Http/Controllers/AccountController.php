<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountGroup;
use App\Models\AccountGroupBs;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = Account::with('group.bsGroup');

        if ($request->filled('group_id')) $query->where('group_id', $request->group_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('alias', 'like', "%{$request->search}%");
            });
        }

        $accounts = $query->orderBy('name')->paginate(50);
        $groups = AccountGroup::orderBy('name')->get();

        return view('accounts.index', compact('accounts', 'groups'));
    }

    public function create()
    {
        $groups = AccountGroup::with('bsGroup')->orderBy('name')->get();
        return view('accounts.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'group_id' => 'required|exists:account_groups,id',
        ]);

        $account = Account::create($request->only([
            'name', 'alias', 'group_id', 'opening_balance', 'opening_type',
        ]));

        $account->update([
            'current_balance' => $account->opening_balance,
            'balance_type' => $account->opening_type,
        ]);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    public function show(Account $account)
    {
        $account->load('group.bsGroup');
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        $groups = AccountGroup::with('bsGroup')->orderBy('name')->get();
        return view('accounts.edit', compact('account', 'groups'));
    }

    public function update(Request $request, Account $account)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'group_id' => 'required|exists:account_groups,id',
        ]);

        $account->update($request->only(['name', 'alias', 'group_id', 'opening_balance', 'opening_type', 'active']));
        $this->accountingService->updateAccountBalance($account->id);

        return redirect()->route('accounts.show', $account)->with('success', 'Account updated successfully.');
    }

    public function ledger(Request $request, Account $account)
    {
        $fromDate = $request->from_date ?? now()->startOfYear()->toDateString();
        $toDate = $request->to_date ?? now()->toDateString();

        $entries = $this->accountingService->getLedger($account->id, $fromDate, $toDate);

        // Calculate running balance
        $openingSign = $account->opening_type === 'Dr' ? 1 : -1;
        $balance = $account->opening_balance * $openingSign;

        // Add opening entries before from_date
        $priorDebits = JournalEntry::where('account_id', $account->id)
            ->where('date', '<', $fromDate)->sum('debit');
        $priorCredits = JournalEntry::where('account_id', $account->id)
            ->where('date', '<', $fromDate)->sum('credit');
        $balance += $priorDebits - $priorCredits;

        $openingBalance = $balance;

        foreach ($entries as $entry) {
            $balance += $entry->debit - $entry->credit;
            $entry->running_balance = abs($balance);
            $entry->balance_type = $balance >= 0 ? 'Dr' : 'Cr';
        }

        return view('accounts.ledger', compact('account', 'entries', 'fromDate', 'toDate', 'openingBalance'));
    }

    // Account Groups
    public function groups()
    {
        $groups = AccountGroup::with('bsGroup', 'parent', 'children')
            ->whereNull('parent_id')->orderBy('name')->get();
        $bsGroups = AccountGroupBs::orderBy('sort_order')->get();

        return view('accounts.groups', compact('groups', 'bsGroups'));
    }

    public function storeGroup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'bs_group_id' => 'required|exists:account_groups_bs,id',
        ]);

        AccountGroup::create($request->only(['name', 'bs_group_id', 'parent_id', 'type']));

        return redirect()->route('accounts.groups')->with('success', 'Account group created.');
    }
}
