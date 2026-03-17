<?php

namespace App\Http\Controllers;

use App\Models\ExpenseVoucher;
use App\Models\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseVoucherController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = ExpenseVoucher::with('account', 'paidFromAccount');
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $vouchers = $query->orderByDesc('date')->paginate(25);
        return view('expense_vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('expense_vouchers.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
            'paid_from_account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request) {
            $voucher = ExpenseVoucher::create(array_merge($request->all(), [
                'voucher_no' => 'EXP-' . str_pad(ExpenseVoucher::count() + 1, 6, '0', STR_PAD_LEFT),
                'created_by' => auth()->id(),
            ]));

            $this->accountingService->createJournalEntry([
                'date' => $request->date,
                'voucher_type' => 'Payment',
                'voucher_no' => $voucher->voucher_no,
                'narration' => $request->narration ?? 'Expense voucher',
                'ref_type' => 'expense_voucher',
                'ref_id' => $voucher->id,
            ], [
                ['account_id' => $request->account_id, 'debit' => $request->amount, 'credit' => 0],
                ['account_id' => $request->paid_from_account_id, 'debit' => 0, 'credit' => $request->amount],
            ]);
        });

        return redirect()->route('expense-vouchers.index')->with('success', __('messages.created'));
    }

    public function show(ExpenseVoucher $expenseVoucher)
    {
        $expenseVoucher->load('account', 'paidFromAccount');
        return view('expense_vouchers.show', compact('expenseVoucher'));
    }
}
