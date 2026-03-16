<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ExpenseCategory::with('account');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $categories = $query->orderBy('name')->paginate(25);

        return view('expense-categories.index', compact('categories'));
    }

    public function create()
    {
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('expense-categories.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
            'account_id' => 'nullable|exists:accounts,id',
        ]);

        ExpenseCategory::create([
            'name' => $request->name,
            'account_id' => $request->account_id,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('expense-categories.index')->with('success', 'Expense category created successfully.');
    }

    public function edit(ExpenseCategory $expenseCategory)
    {
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('expense-categories.edit', compact('expenseCategory', 'accounts'));
    }

    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name,' . $expenseCategory->id,
            'account_id' => 'nullable|exists:accounts,id',
        ]);

        $expenseCategory->update([
            'name' => $request->name,
            'account_id' => $request->account_id,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('expense-categories.index')->with('success', 'Expense category updated successfully.');
    }
}
