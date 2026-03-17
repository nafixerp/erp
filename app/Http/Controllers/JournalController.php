<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = JournalEntry::with('account', 'contraAccount');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('voucher_type')) $query->where('voucher_type', $request->voucher_type);
        if ($request->filled('account_id')) $query->where('account_id', $request->account_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('voucher_no', 'like', "%{$request->search}%")
                  ->orWhere('narration', 'like', "%{$request->search}%");
            });
        }

        $entries = $query->orderByDesc('date')->orderByDesc('id')->paginate(50);
        $accounts = Account::orderBy('name')->get();

        return view('journal.index', compact('entries', 'accounts'));
    }

    public function create()
    {
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('journal.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'narration' => 'nullable|string|max:500',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,id',
        ]);

        $voucherNo = 'JV-' . str_pad((JournalEntry::where('voucher_type', 'Journal')->count() + 1), 6, '0', STR_PAD_LEFT);

        $this->accountingService->createJournalEntry([
            'date' => $request->date,
            'voucher_type' => $request->voucher_type ?? 'Journal',
            'voucher_no' => $voucherNo,
            'narration' => $request->narration,
        ], $request->lines);

        return redirect()->route('journal.index')->with('success', 'Journal entry created successfully.');
    }

    public function daybook(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        $entries = JournalEntry::with('account', 'contraAccount')
            ->where('date', $date)
            ->orderBy('voucher_type')
            ->orderBy('id')
            ->get();

        $summary = $entries->groupBy('voucher_type')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total_debit' => $group->sum('debit'),
                'total_credit' => $group->sum('credit'),
            ];
        });

        return view('journal.daybook', compact('entries', 'date', 'summary'));
    }
}
