<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Client;
use App\Models\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(protected AccountingService $accountingService) {}

    public function index(Request $request)
    {
        $query = Payment::with('client', 'account');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);

        $payments = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'customer')->orderBy('name')->get();
        $bankAccounts = Account::whereHas('group', fn($q) => $q->where('type', 'Bank'))->orderBy('name')->get();
        $nextNo = 'PAY-' . str_pad((Payment::count() + 1), 6, '0', STR_PAD_LEFT);

        return view('payments.create', compact('clients', 'bankAccounts', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_mode' => 'required|in:cash,cheque,bank_transfer,upi',
        ]);

        $payment = DB::transaction(function () use ($request) {
            $payment = Payment::create([
                'date' => $request->date,
                'payment_no' => $request->payment_no ?: ('PAY-' . str_pad((Payment::count() + 1), 6, '0', STR_PAD_LEFT)),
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

            $payment->load('client');
            $this->accountingService->postPayment($payment);

            return $payment;
        });

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('client', 'account');
        return view('payments.show', compact('payment'));
    }
}
