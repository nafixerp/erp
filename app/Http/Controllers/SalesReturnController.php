<?php

namespace App\Http\Controllers;

use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\Sale;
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

class SalesReturnController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected InventoryService $inventoryService,
        protected TaxService $taxService,
    ) {}

    public function index(Request $request)
    {
        $query = SalesReturn::with('client', 'sale');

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
        return view('sales_returns.index', compact('returns'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'vendor')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $places = Place::where('active', true)->get();
        $sales = Sale::where('status', 'confirmed')->orderByDesc('id')->limit(100)->get();
        $nextNo = $this->getNextReturnNo();

        return view('sales_returns.create', compact('clients', 'items', 'places', 'sales', 'nextNo'));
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

            $return = SalesReturn::create([
                'date' => $request->date,
                'return_no' => $request->return_no ?: $this->getNextReturnNo(),
                'sale_id' => $request->sale_id,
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

                SalesReturnItem::create([
                    'sales_return_id' => $return->id,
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

            // Add stock back via InventoryService
            $return->load('items');
            $this->inventoryService->processSalesReturnStock($return);

            // Post reversal journal entry (Dr Sales/Tax, Cr Customer)
            $return->load('client');
            $this->postSalesReturnJournal($return);

            return $return;
        });

        return redirect()->route('sales-returns.show', $return)->with('success', 'Sales return created successfully.');
    }

    public function show(SalesReturn $salesReturn)
    {
        $salesReturn->load('items.item', 'client', 'sale');
        return view('sales_returns.show', compact('salesReturn'));
    }

    protected function getNextReturnNo(): string
    {
        $last = SalesReturn::orderByDesc('id')->first();
        $lastNum = $last ? intval(preg_replace('/[^0-9]/', '', $last->return_no)) : 0;
        return 'SRN-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Post journal entry for a sales return.
     * Dr Sales Account (taxable amount)
     * Dr SGST/CGST/IGST Output (tax reversal)
     * Cr Customer Account (net amount)
     */
    protected function postSalesReturnJournal(SalesReturn $return): void
    {
        $lines = [];

        // Debit: Sales Account
        $salesAccountId = Setting::getValue('sales_account_id', 'accounts');
        if (!$salesAccountId) {
            $salesAccountId = Account::where('name', 'LIKE', '%Sales Account%')->first()?->id;
        }
        if ($salesAccountId) {
            $lines[] = ['account_id' => $salesAccountId, 'debit' => $return->taxable_amount, 'credit' => 0];
        }

        // Debit: SGST Output
        if ($return->sgst_amount > 0) {
            $sgstAccountId = Setting::getValue('sgst_output_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%SGST Output%')->first()?->id;
            if ($sgstAccountId) {
                $lines[] = ['account_id' => $sgstAccountId, 'debit' => $return->sgst_amount, 'credit' => 0];
            }
        }

        // Debit: CGST Output
        if ($return->cgst_amount > 0) {
            $cgstAccountId = Setting::getValue('cgst_output_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%CGST Output%')->first()?->id;
            if ($cgstAccountId) {
                $lines[] = ['account_id' => $cgstAccountId, 'debit' => $return->cgst_amount, 'credit' => 0];
            }
        }

        // Debit: IGST Output
        if ($return->igst_amount > 0) {
            $igstAccountId = Setting::getValue('igst_output_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%IGST Output%')->first()?->id;
            if ($igstAccountId) {
                $lines[] = ['account_id' => $igstAccountId, 'debit' => $return->igst_amount, 'credit' => 0];
            }
        }

        // Debit: Round Off (if positive round-off means we rounded up, customer gets more back)
        if ($return->round_off != 0) {
            $roundOffAccountId = Setting::getValue('round_off_account_id', 'accounts')
                ?: Account::where('name', 'LIKE', '%Round Off%')->first()?->id;
            if ($roundOffAccountId) {
                if ($return->round_off > 0) {
                    $lines[] = ['account_id' => $roundOffAccountId, 'debit' => $return->round_off, 'credit' => 0];
                } else {
                    $lines[] = ['account_id' => $roundOffAccountId, 'debit' => 0, 'credit' => abs($return->round_off)];
                }
            }
        }

        // Credit: Customer Account
        $lines[] = [
            'account_id' => $return->client->account_id,
            'debit' => 0,
            'credit' => $return->net_amount,
        ];

        $this->accountingService->createJournalEntry([
            'date' => $return->date,
            'voucher_type' => 'Sales Return',
            'voucher_no' => $return->return_no,
            'narration' => "Sales Return {$return->return_no} from {$return->client->name}",
            'ref_type' => 'sales_returns',
            'ref_id' => $return->id,
        ], $lines);
    }
}
