<?php

namespace App\Http\Controllers;

use App\Models\CreditDebitNote;
use App\Models\Client;
use App\Models\Account;
use App\Models\Setting;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditDebitNoteController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
    ) {}

    public function index(Request $request)
    {
        $query = CreditDebitNote::with('client');

        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('note_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $notes = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('credit_debit_notes.index', compact('notes'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $nextCreditNo = $this->getNextNoteNo('credit');
        $nextDebitNo = $this->getNextNoteNo('debit');

        return view('credit_debit_notes.create', compact('clients', 'nextCreditNo', 'nextDebitNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:credit,debit',
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:500',
        ]);

        $note = DB::transaction(function () use ($request) {
            $client = Client::find($request->client_id);

            $sgstAmount = $request->sgst_amount ?? 0;
            $cgstAmount = $request->cgst_amount ?? 0;
            $igstAmount = $request->igst_amount ?? 0;
            $totalAmount = $request->amount + $sgstAmount + $cgstAmount + $igstAmount;

            $note = CreditDebitNote::create([
                'type' => $request->type,
                'date' => $request->date,
                'note_no' => $request->note_no ?: $this->getNextNoteNo($request->type),
                'client_id' => $request->client_id,
                'account_id' => $request->account_id,
                'amount' => $request->amount,
                'sgst_amount' => $sgstAmount,
                'cgst_amount' => $cgstAmount,
                'igst_amount' => $igstAmount,
                'total_amount' => $totalAmount,
                'reason' => $request->reason,
                'original_invoice' => $request->original_invoice,
                'status' => 'confirmed',
                'created_by' => auth()->id(),
            ]);

            // Post journal entry
            $this->postNoteJournal($note, $client);

            return $note;
        });

        return redirect()->route('credit-debit-notes.show', $note)->with('success', ucfirst($note->type) . ' note created successfully.');
    }

    public function show(CreditDebitNote $creditDebitNote)
    {
        $creditDebitNote->load('client', 'account');
        return view('credit_debit_notes.show', compact('creditDebitNote'));
    }

    protected function getNextNoteNo(string $type): string
    {
        $prefix = $type === 'credit' ? 'CN-' : 'DN-';
        $last = CreditDebitNote::where('type', $type)->orderByDesc('id')->first();
        $lastNum = $last ? intval(preg_replace('/[^0-9]/', '', $last->note_no)) : 0;
        return $prefix . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Post journal entry for a credit/debit note.
     *
     * Credit Note (issued to customer - reduces receivable):
     *   Dr Sales / Discount Allowed / specified account
     *   Cr Customer Account
     *
     * Debit Note (issued to vendor - reduces payable):
     *   Dr Vendor Account
     *   Cr Purchase / Discount Received / specified account
     */
    protected function postNoteJournal(CreditDebitNote $note, Client $client): void
    {
        $lines = [];

        if ($note->type === 'credit') {
            // Credit note: Dr contra account, Cr customer
            $contraAccountId = $note->account_id;
            if (!$contraAccountId) {
                $contraAccountId = Setting::getValue('sales_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%Sales Account%')->first()?->id;
            }

            if ($contraAccountId) {
                $lines[] = ['account_id' => $contraAccountId, 'debit' => $note->amount, 'credit' => 0];
            }

            // Debit tax accounts (reversing output tax)
            if ($note->sgst_amount > 0) {
                $sgstAccountId = Setting::getValue('sgst_output_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%SGST Output%')->first()?->id;
                if ($sgstAccountId) {
                    $lines[] = ['account_id' => $sgstAccountId, 'debit' => $note->sgst_amount, 'credit' => 0];
                }
            }

            if ($note->cgst_amount > 0) {
                $cgstAccountId = Setting::getValue('cgst_output_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%CGST Output%')->first()?->id;
                if ($cgstAccountId) {
                    $lines[] = ['account_id' => $cgstAccountId, 'debit' => $note->cgst_amount, 'credit' => 0];
                }
            }

            if ($note->igst_amount > 0) {
                $igstAccountId = Setting::getValue('igst_output_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%IGST Output%')->first()?->id;
                if ($igstAccountId) {
                    $lines[] = ['account_id' => $igstAccountId, 'debit' => $note->igst_amount, 'credit' => 0];
                }
            }

            // Credit: Customer Account
            $lines[] = ['account_id' => $client->account_id, 'debit' => 0, 'credit' => $note->total_amount];

        } else {
            // Debit note: Dr vendor, Cr contra account
            $lines[] = ['account_id' => $client->account_id, 'debit' => $note->total_amount, 'credit' => 0];

            $contraAccountId = $note->account_id;
            if (!$contraAccountId) {
                $contraAccountId = Setting::getValue('purchases_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%Purchase Account%')->first()?->id;
            }

            if ($contraAccountId) {
                $lines[] = ['account_id' => $contraAccountId, 'debit' => 0, 'credit' => $note->amount];
            }

            // Credit tax accounts (reversing input tax)
            if ($note->sgst_amount > 0) {
                $sgstAccountId = Setting::getValue('sgst_input_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%SGST Input%')->first()?->id;
                if ($sgstAccountId) {
                    $lines[] = ['account_id' => $sgstAccountId, 'debit' => 0, 'credit' => $note->sgst_amount];
                }
            }

            if ($note->cgst_amount > 0) {
                $cgstAccountId = Setting::getValue('cgst_input_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%CGST Input%')->first()?->id;
                if ($cgstAccountId) {
                    $lines[] = ['account_id' => $cgstAccountId, 'debit' => 0, 'credit' => $note->cgst_amount];
                }
            }

            if ($note->igst_amount > 0) {
                $igstAccountId = Setting::getValue('igst_input_account_id', 'accounts')
                    ?: Account::where('name', 'LIKE', '%IGST Input%')->first()?->id;
                if ($igstAccountId) {
                    $lines[] = ['account_id' => $igstAccountId, 'debit' => 0, 'credit' => $note->igst_amount];
                }
            }
        }

        $typeLabel = $note->type === 'credit' ? 'Credit Note' : 'Debit Note';

        $this->accountingService->createJournalEntry([
            'date' => $note->date,
            'voucher_type' => $typeLabel,
            'voucher_no' => $note->note_no,
            'narration' => "{$typeLabel} {$note->note_no} - {$client->name} - {$note->reason}",
            'ref_type' => 'credit_debit_notes',
            'ref_id' => $note->id,
        ], $lines);
    }
}
