<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Client;
use App\Models\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CollectionController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = Collection::with('client', 'account');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);

        $collections = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('collections.index', compact('collections'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'vendor')->orderBy('name')->get();
        $bankAccounts = Account::whereHas('group', fn($q) => $q->where('type', 'Bank'))->orderBy('name')->get();
        $nextNo = 'RCT-' . str_pad((Collection::count() + 1), 6, '0', STR_PAD_LEFT);

        return view('collections.create', compact('clients', 'bankAccounts', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_mode' => 'required|in:cash,cheque,bank_transfer,upi',
        ]);

        $collection = DB::transaction(function () use ($request) {
            $collection = Collection::create([
                'date' => $request->date,
                'receipt_no' => $request->receipt_no ?: ('RCT-' . str_pad((Collection::count() + 1), 6, '0', STR_PAD_LEFT)),
                'client_id' => $request->client_id,
                'account_id' => $request->account_id,
                'payment_mode' => $request->payment_mode,
                'amount' => $request->amount,
                'discount' => $request->discount ?? 0,
                'cheque_no' => $request->cheque_no,
                'cheque_date' => $request->cheque_date,
                'bank_name' => $request->bank_name,
                'upi_ref' => $request->upi_ref,
                'narration' => $request->narration,
                'status' => 'confirmed',
                'created_by' => auth()->id(),
            ]);

            $collection->load('client');
            $this->accountingService->postReceipt($collection);

            return $collection;
        });

        return redirect()->route('collections.index')->with('success', 'Receipt recorded successfully.');
    }

    public function show(Collection $collection)
    {
        $collection->load('client', 'account');
        return view('collections.show', compact('collection'));
    }

    public function print(Collection $collection)
    {
        $collection->load('client', 'account');
        $company = \App\Models\Company::first();
        return view('print.receipt', compact('collection', 'company'));
    }
}
