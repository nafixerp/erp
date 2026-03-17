<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $query = Budget::with('financialYear');

        if ($request->filled('financial_year_id')) {
            $query->where('financial_year_id', $request->financial_year_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $budgets = $query->orderByDesc('id')->paginate(25);
        $financialYears = FinancialYear::orderByDesc('start_date')->get();

        return view('budgets.index', compact('budgets', 'financialYears'));
    }

    public function create()
    {
        $accounts = Account::where('active', true)->orderBy('name')->get();
        $financialYears = FinancialYear::orderByDesc('start_date')->get();

        return view('budgets.create', compact('accounts', 'financialYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'financial_year_id' => 'required|exists:financial_years,id',
            'items' => 'required|array|min:1',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.jan' => 'nullable|numeric|min:0',
            'items.*.feb' => 'nullable|numeric|min:0',
            'items.*.mar' => 'nullable|numeric|min:0',
            'items.*.apr' => 'nullable|numeric|min:0',
            'items.*.may' => 'nullable|numeric|min:0',
            'items.*.jun' => 'nullable|numeric|min:0',
            'items.*.jul' => 'nullable|numeric|min:0',
            'items.*.aug' => 'nullable|numeric|min:0',
            'items.*.sep' => 'nullable|numeric|min:0',
            'items.*.oct' => 'nullable|numeric|min:0',
            'items.*.nov' => 'nullable|numeric|min:0',
            'items.*.dec_amt' => 'nullable|numeric|min:0',
        ]);

        $budget = DB::transaction(function () use ($request) {
            $financialYear = FinancialYear::findOrFail($request->financial_year_id);

            $budget = Budget::create([
                'name' => $request->name,
                'financial_year_id' => $request->financial_year_id,
                'start_date' => $financialYear->start_date,
                'end_date' => $financialYear->end_date,
                'status' => $request->status ?? 'draft',
            ]);

            foreach ($request->items as $itemData) {
                $months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec_amt'];
                $total = 0;
                foreach ($months as $month) {
                    $total += $itemData[$month] ?? 0;
                }

                BudgetItem::create([
                    'budget_id' => $budget->id,
                    'account_id' => $itemData['account_id'],
                    'jan' => $itemData['jan'] ?? 0,
                    'feb' => $itemData['feb'] ?? 0,
                    'mar' => $itemData['mar'] ?? 0,
                    'apr' => $itemData['apr'] ?? 0,
                    'may' => $itemData['may'] ?? 0,
                    'jun' => $itemData['jun'] ?? 0,
                    'jul' => $itemData['jul'] ?? 0,
                    'aug' => $itemData['aug'] ?? 0,
                    'sep' => $itemData['sep'] ?? 0,
                    'oct' => $itemData['oct'] ?? 0,
                    'nov' => $itemData['nov'] ?? 0,
                    'dec_amt' => $itemData['dec_amt'] ?? 0,
                    'total' => $total,
                ]);
            }

            return $budget;
        });

        return redirect()->route('budgets.show', $budget)->with('success', 'Budget created successfully.');
    }

    public function show(Budget $budget)
    {
        $budget->load('financialYear', 'items.account');

        // Build budget vs actual comparison
        $comparison = [];
        foreach ($budget->items as $item) {
            $monthColumns = [
                1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'apr',
                5 => 'may', 6 => 'jun', 7 => 'jul', 8 => 'aug',
                9 => 'sep', 10 => 'oct', 11 => 'nov', 12 => 'dec_amt',
            ];

            $monthlyData = [];
            $totalBudgeted = 0;
            $totalActual = 0;

            foreach ($monthColumns as $monthNum => $col) {
                $budgetedAmount = $item->{$col} ?? 0;

                // Query actual amounts from journal entries for this account and month
                $startDate = $budget->start_date->copy();
                // Determine the year for this month based on financial year
                $year = $startDate->year;
                if ($monthNum < $startDate->month) {
                    $year = $startDate->year + 1;
                }

                $monthStart = \Carbon\Carbon::create($year, $monthNum, 1)->startOfMonth();
                $monthEnd = $monthStart->copy()->endOfMonth();

                // Only query if within budget date range
                $actualAmount = 0;
                if ($monthStart->lte($budget->end_date) && $monthEnd->gte($budget->start_date)) {
                    $debits = JournalEntry::where('account_id', $item->account_id)
                        ->whereBetween('date', [$monthStart, $monthEnd])
                        ->sum('debit');
                    $credits = JournalEntry::where('account_id', $item->account_id)
                        ->whereBetween('date', [$monthStart, $monthEnd])
                        ->sum('credit');
                    $actualAmount = $debits - $credits;
                }

                $monthlyData[$col] = [
                    'budgeted' => $budgetedAmount,
                    'actual' => $actualAmount,
                    'variance' => $budgetedAmount - $actualAmount,
                ];

                $totalBudgeted += $budgetedAmount;
                $totalActual += $actualAmount;
            }

            $comparison[] = [
                'account' => $item->account,
                'months' => $monthlyData,
                'total_budgeted' => $totalBudgeted,
                'total_actual' => $totalActual,
                'total_variance' => $totalBudgeted - $totalActual,
            ];
        }

        return view('budgets.show', compact('budget', 'comparison'));
    }

    public function edit(Budget $budget)
    {
        $budget->load('items');
        $accounts = Account::where('active', true)->orderBy('name')->get();
        $financialYears = FinancialYear::orderByDesc('start_date')->get();

        return view('budgets.edit', compact('budget', 'accounts', 'financialYears'));
    }

    public function update(Request $request, Budget $budget)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'financial_year_id' => 'required|exists:financial_years,id',
            'items' => 'required|array|min:1',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.jan' => 'nullable|numeric|min:0',
            'items.*.feb' => 'nullable|numeric|min:0',
            'items.*.mar' => 'nullable|numeric|min:0',
            'items.*.apr' => 'nullable|numeric|min:0',
            'items.*.may' => 'nullable|numeric|min:0',
            'items.*.jun' => 'nullable|numeric|min:0',
            'items.*.jul' => 'nullable|numeric|min:0',
            'items.*.aug' => 'nullable|numeric|min:0',
            'items.*.sep' => 'nullable|numeric|min:0',
            'items.*.oct' => 'nullable|numeric|min:0',
            'items.*.nov' => 'nullable|numeric|min:0',
            'items.*.dec_amt' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $budget) {
            $financialYear = FinancialYear::findOrFail($request->financial_year_id);

            $budget->update([
                'name' => $request->name,
                'financial_year_id' => $request->financial_year_id,
                'start_date' => $financialYear->start_date,
                'end_date' => $financialYear->end_date,
                'status' => $request->status ?? $budget->status,
            ]);

            // Replace budget items
            $budget->items()->delete();

            foreach ($request->items as $itemData) {
                $months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec_amt'];
                $total = 0;
                foreach ($months as $month) {
                    $total += $itemData[$month] ?? 0;
                }

                BudgetItem::create([
                    'budget_id' => $budget->id,
                    'account_id' => $itemData['account_id'],
                    'jan' => $itemData['jan'] ?? 0,
                    'feb' => $itemData['feb'] ?? 0,
                    'mar' => $itemData['mar'] ?? 0,
                    'apr' => $itemData['apr'] ?? 0,
                    'may' => $itemData['may'] ?? 0,
                    'jun' => $itemData['jun'] ?? 0,
                    'jul' => $itemData['jul'] ?? 0,
                    'aug' => $itemData['aug'] ?? 0,
                    'sep' => $itemData['sep'] ?? 0,
                    'oct' => $itemData['oct'] ?? 0,
                    'nov' => $itemData['nov'] ?? 0,
                    'dec_amt' => $itemData['dec_amt'] ?? 0,
                    'total' => $total,
                ]);
            }
        });

        return redirect()->route('budgets.show', $budget)->with('success', 'Budget updated successfully.');
    }
}
