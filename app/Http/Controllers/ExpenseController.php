<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
    ) {}

    public function index(Request $request)
    {
        $query = Expense::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('expense_no', 'like', "%{$request->search}%")
                  ->orWhere('paid_to', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->where('date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('date', '<=', $request->to_date);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $expenses = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        $categories = ExpenseCategory::where('active', true)->orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function create()
    {
        $categories = ExpenseCategory::where('active', true)->orderBy('name')->get();
        $accounts = Account::whereHas('group', function ($q) {
            $q->whereIn('name', ['Cash', 'Bank', 'Bank Account', 'Cash-in-Hand', 'Bank Accounts']);
        })->where('active', true)->orderBy('name')->get();
        $nextNo = $this->getNextExpenseNo();

        return view('expenses.create', compact('categories', 'accounts', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:expense_categories,id',
            'account_id' => 'required|exists:accounts,id',
            'paid_to' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'payment_mode' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ]);

        $expense = DB::transaction(function () use ($request) {
            $category = ExpenseCategory::with('account')->findOrFail($request->category_id);

            $taxAmount = $request->tax_amount ?? 0;
            $totalAmount = $request->amount + $taxAmount;

            $expense = Expense::create([
                'date' => $request->date,
                'expense_no' => $request->expense_no ?: $this->getNextExpenseNo(),
                'category_id' => $request->category_id,
                'account_id' => $request->account_id,
                'paid_to' => $request->paid_to,
                'amount' => $request->amount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_mode' => $request->payment_mode ?? 'cash',
                'reference' => $request->reference,
                'description' => $request->description,
                'status' => 'confirmed',
                'created_by' => auth()->id(),
            ]);

            // Post journal entry: Dr Expense Category Account, Cr Payment Account (Cash/Bank)
            $expenseAccountId = $category->account_id;
            if ($expenseAccountId) {
                $this->accountingService->createJournalEntry([
                    'date' => $expense->date,
                    'voucher_type' => 'Expense',
                    'voucher_no' => $expense->expense_no,
                    'narration' => "Expense: {$category->name} - {$expense->paid_to}",
                    'ref_type' => 'expenses',
                    'ref_id' => $expense->id,
                ], [
                    ['account_id' => $expenseAccountId, 'debit' => $totalAmount, 'credit' => 0],
                    ['account_id' => $request->account_id, 'debit' => 0, 'credit' => $totalAmount],
                ]);
            }

            return $expense;
        });

        return redirect()->route('expenses.show', $expense)->with('success', 'Expense created successfully.');
    }

    public function show(Expense $expense)
    {
        $expense->load('category', 'account');
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::where('active', true)->orderBy('name')->get();
        $accounts = Account::whereHas('group', function ($q) {
            $q->whereIn('name', ['Cash', 'Bank', 'Bank Account', 'Cash-in-Hand', 'Bank Accounts']);
        })->where('active', true)->orderBy('name')->get();

        return view('expenses.edit', compact('expense', 'categories', 'accounts'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:expense_categories,id',
            'account_id' => 'required|exists:accounts,id',
            'paid_to' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'payment_mode' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $expense) {
            // Reverse old journal entries
            $this->accountingService->reverseEntries('expenses', $expense->id);

            $category = ExpenseCategory::with('account')->findOrFail($request->category_id);

            $taxAmount = $request->tax_amount ?? 0;
            $totalAmount = $request->amount + $taxAmount;

            $expense->update([
                'date' => $request->date,
                'category_id' => $request->category_id,
                'account_id' => $request->account_id,
                'paid_to' => $request->paid_to,
                'amount' => $request->amount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_mode' => $request->payment_mode ?? 'cash',
                'reference' => $request->reference,
                'description' => $request->description,
            ]);

            // Re-post journal entry
            $expenseAccountId = $category->account_id;
            if ($expenseAccountId) {
                $this->accountingService->createJournalEntry([
                    'date' => $expense->date,
                    'voucher_type' => 'Expense',
                    'voucher_no' => $expense->expense_no,
                    'narration' => "Expense: {$category->name} - {$expense->paid_to}",
                    'ref_type' => 'expenses',
                    'ref_id' => $expense->id,
                ], [
                    ['account_id' => $expenseAccountId, 'debit' => $totalAmount, 'credit' => 0],
                    ['account_id' => $request->account_id, 'debit' => 0, 'credit' => $totalAmount],
                ]);
            }
        });

        return redirect()->route('expenses.show', $expense)->with('success', 'Expense updated successfully.');
    }

    protected function getNextExpenseNo(): string
    {
        $lastExpense = Expense::orderByDesc('id')->first();
        $lastNum = $lastExpense ? intval(preg_replace('/[^0-9]/', '', $lastExpense->expense_no)) : 0;
        return 'EXP-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }
}
