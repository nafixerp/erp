<?php

namespace App\Http\Controllers;

use App\Models\PdcEntry;
use App\Models\Client;
use App\Models\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PdcController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = PdcEntry::with('client', 'account');
        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('from_date')) $query->where('cheque_date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('cheque_date', '<=', $request->to_date);
        $entries = $query->orderBy('cheque_date')->paginate(25);
        return view('pdc.index', compact('entries'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $accounts = Account::where('active', true)->orderBy('name')->get();
        return view('pdc.create', compact('clients', 'accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:received,issued',
            'client_id' => 'required|exists:clients,id',
            'cheque_no' => 'required',
            'cheque_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
        ]);
        PdcEntry::create(array_merge($request->all(), ['created_by' => auth()->id()]));
        return redirect()->route('pdc.index')->with('success', __('messages.created'));
    }

    public function show(PdcEntry $pdc)
    {
        $pdc->load('client', 'account');
        return view('pdc.show', compact('pdc'));
    }

    public function clear(PdcEntry $pdc)
    {
        DB::transaction(function () use ($pdc) {
            $pdc->update(['status' => 'cleared', 'cleared_date' => now()]);

            if ($pdc->type === 'received') {
                $this->accountingService->createJournalEntry([
                    'date' => now()->toDateString(),
                    'voucher_type' => 'Receipt',
                    'voucher_no' => 'PDC-' . $pdc->cheque_no,
                    'narration' => "PDC cleared: {$pdc->cheque_no}",
                    'ref_type' => 'pdc',
                    'ref_id' => $pdc->id,
                ], [
                    ['account_id' => $pdc->account_id, 'debit' => $pdc->amount, 'credit' => 0],
                    ['account_id' => $pdc->client->account_id, 'debit' => 0, 'credit' => $pdc->amount],
                ]);
            }
        });

        return redirect()->route('pdc.show', $pdc)->with('success', __('messages.cheque_cleared'));
    }

    public function bounce(PdcEntry $pdc)
    {
        $pdc->update(['status' => 'bounced']);
        return redirect()->route('pdc.show', $pdc)->with('success', __('messages.cheque_bounced'));
    }
}
