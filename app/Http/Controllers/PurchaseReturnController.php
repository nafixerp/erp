<?php

namespace App\Http\Controllers;

use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Purchase;
use App\Models\Client;
use App\Models\Item;
use App\Models\Account;
use App\Models\Place;
use App\Models\Setting;
use App\Services\AccountingService;
use App\Services\InventoryService;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected InventoryService $inventoryService,
        protected TaxService $taxService,
    ) {}

    public function index(Request $request)
    {
        $query = PurchaseReturn::with('client', 'purchase');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('return_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $returns = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('purchase_returns.index', compact('returns'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'customer')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $places = Place::where('active', true)->get();
        $purchases = Purchase::where('status', 'confirmed')->orderByDesc('id')->limit(100)->get();
        $nextNo = $this->getNextReturnNo();

        return view('purchase_returns.create', compact('clients', 'items', 'places', 'purchases', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        $return = DB::transaction(function () use ($request) {
            $client = Client::with('stateInfo')->find($request->client_id);
            $isInterstate = $this->taxService->isInterstate($client->stateInfo?->code);

            $return = PurchaseReturn::create([
                'date' => $request->date,
                'return_no' => $request->return_no ?: $this->getNextReturnNo(),
                'purchase_id' => $request->purchase_id,
                'original_invoice' => $request->original_invoice,
                'client_id' => $request->client_id,
                'bill_type_id' => $request->bill_type_id,
                'place_id' => $request->place_id,
                'narration' => $request->narration,
                'status' => 'confirmed',
                'created_by' => auth()->id(),
            ]);

            $subtotal = 0;
            $totalSgst = 0;
            $totalCgst = 0;
            $totalIgst = 0;
            $totalDiscount = 0;

            foreach ($request->items as $lineData) {
                $item = Item::find($lineData['item_id']);
                $calc = $this->taxService->calculateLineItem(
                    $lineData['quantity'],
                    $lineData['rate'],
                    $lineData['discount_pct'] ?? 0,
                    $item->tax_group_id,
                    $isInterstate
                );

                PurchaseReturnItem::create([
                    'purchase_return_id' => $return->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'place_id' => $lineData['place_id'] ?? $request->place_id,
                    'unit_id' => $item->unit_id,
                    'quantity' => $lineData['quantity'],
                    'rate' => $lineData['rate'],
                    'amount' => $calc['amount'],
                    'discount_pct' => $calc['discount_pct'],
                    'discount_amount' => $calc['discount_amount'],
                    'taxable_amount' => $calc['taxable_amount'],
                    'sgst_pct' => $calc['sgst_rate'],
                    'sgst_amount' => $calc['sgst_amount'],
                    'cgst_pct' => $calc['cgst_rate'],
                    'cgst_amount' => $calc['cgst_amount'],
                    'igst_pct' => $calc['igst_rate'],
                    'igst_amount' => $calc['igst_amount'],
                    'total' => $calc['total_with_tax'],
                ]);

                $subtotal += $calc['amount'];
                $totalDiscount += $calc['discount_amount'];
                $totalSgst += $calc['sgst_amount'];
                $totalCgst += $calc['cgst_amount'];
                $totalIgst += $calc['igst_amount'];
            }

            $taxableAmount = $subtotal - $totalDiscount;
            $totalBeforeRound = $taxableAmount + $totalSgst + $totalCgst + $totalIgst;
            $roundData = $this->taxService->roundOff($totalBeforeRound);

            $return->update([
                'subtotal' => $subtotal,
                'discount_amount' => $totalDiscount,
                'taxable_amount' => $taxableAmount,
                'sgst_amount' => $totalSgst,
                'cgst_amount' => $totalCgst,
                'igst_amount' => $totalIgst,
                'round_off' => $roundData['round_off'],
                'total_amount' => $roundData['rounded_amount'],
                'net_amount' => $roundData['rounded_amount'],
            ]);

            // Deduct stock via InventoryService
            $return->load('items');
            $this->inventoryService->processPurchaseReturnStock($return);

            // Post journal entry (Dr Vendor, Cr Purchase/Tax)
            $return->load('client');
            $this->postPurchaseReturnJournal($return);

            return $return;
        });

        return redirect()->route('purchase-returns.show', $return)->with('success', 'Purchase return created successfully.');
    }

    public function show(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load('items.item', 'client', 'purchase');
        return view('purchase_returns.show', compact('purchaseReturn'));
    }

    protected function getNextReturnNo(): string
    {
        $last = PurchaseReturn::orderByDesc('id')->first();
        $lastNum = $last ? intval(preg_replace('/[^0-9]/', '', $last->return_no)) : 0;
        return 'PRN-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Post journal entry for a purchase return.
     * Dr Vendor Account (net amount)
     * Cr Purchase Account (taxable amount)
     * Cr SGST/CGST/IGST Input (tax reversal)
     */
    protected function postPurchaseReturnJournal(PurchaseReturn $return): void
    {
        $lines = [];

        // Debit: Vendor Account
        $lines[] = [
            'account_id' => $return->client->account_id,
            'debit' => $return->net_amount,
            'credit' => 0,
        ];

        // Credit: Purchase Account
        $purchaseAccountId = Setting::getValue('purchases_account_id', 'accounts');
        if (!$purchaseAccountId) {
            $purchaseAccountId = Account::where('name', 'LIKE', '%Purchase Account%')->first()?->id;
        }
        if ($purchaseAccountId) {
            $lines[] = ['account_id' => $purchaseAccountId, 'debit' => 0, 'credit' => $return->taxable_amount];
        }

        // Credit: SGST Input
        if ($return->sgst_amount > 0) {
            $sgstAccountId = Setting::getValue('sgst_input_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%SGST Input%')->first()?->id;
            if ($sgstAccountId) {
                $lines[] = ['account_id' => $sgstAccountId, 'debit' => 0, 'credit' => $return->sgst_amount];
            }
        }

        // Credit: CGST Input
        if ($return->cgst_amount > 0) {
            $cgstAccountId = Setting::getValue('cgst_input_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%CGST Input%')->first()?->id;
            if ($cgstAccountId) {
                $lines[] = ['account_id' => $cgstAccountId, 'debit' => 0, 'credit' => $return->cgst_amount];
            }
        }

        // Credit: IGST Input
        if ($return->igst_amount > 0) {
            $igstAccountId = Setting::getValue('igst_input_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%IGST Input%')->first()?->id;
            if ($igstAccountId) {
                $lines[] = ['account_id' => $igstAccountId, 'debit' => 0, 'credit' => $return->igst_amount];
            }
        }

        // Credit/Debit: Round Off
        if ($return->round_off != 0) {
            $roundOffAccountId = Setting::getValue('round_off_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%Round Off%')->first()?->id;
            if ($roundOffAccountId) {
                if ($return->round_off > 0) {
                    $lines[] = ['account_id' => $roundOffAccountId, 'debit' => 0, 'credit' => $return->round_off];
                } else {
                    $lines[] = ['account_id' => $roundOffAccountId, 'debit' => abs($return->round_off), 'credit' => 0];
                }
            }
        }

        $this->accountingService->createJournalEntry([
            'date' => $return->date,
            'voucher_type' => 'Purchase Return',
            'voucher_no' => $return->return_no,
            'narration' => "Purchase Return {$return->return_no} to {$return->client->name}",
            'ref_type' => 'purchase_returns',
            'ref_id' => $return->id,
        ], $lines);
    }
}
