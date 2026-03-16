<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Client;
use App\Models\Item;
use App\Models\BillType;
use App\Models\Place;
use App\Services\AccountingService;
use App\Services\InventoryService;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected InventoryService $inventoryService,
        protected TaxService $taxService,
    ) {}

    public function index(Request $request)
    {
        $query = Purchase::with('client', 'billType')->where('status', '!=', 'cancelled');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $purchases = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'customer')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $billTypes = BillType::where('active', true)->get();
        $places = Place::where('active', true)->get();
        $nextNo = $this->getNextInvoiceNo();

        return view('purchases.create', compact('clients', 'items', 'billTypes', 'places', 'nextNo'));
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

        $purchase = DB::transaction(function () use ($request) {
            $client = Client::with('stateInfo')->find($request->client_id);
            $isInterstate = $this->taxService->isInterstate($client->stateInfo?->code);

            $purchase = Purchase::create([
                'date' => $request->date,
                'invoice_no' => $request->invoice_no ?: $this->getNextInvoiceNo(),
                'vendor_invoice' => $request->vendor_invoice,
                'vendor_invoice_date' => $request->vendor_invoice_date,
                'bill_type_id' => $request->bill_type_id,
                'client_id' => $request->client_id,
                'place_id' => $request->place_id,
                'payment_mode' => $request->payment_mode ?? 'credit',
                'narration' => $request->narration,
                'status' => 'confirmed',
                'created_by' => auth()->id(),
            ]);

            $subtotal = 0;
            $totalSgst = 0;
            $totalCgst = 0;
            $totalIgst = 0;
            $totalCess = 0;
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

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'place_id' => $lineData['place_id'] ?? $request->place_id,
                    'unit_id' => $item->unit_id,
                    'quantity' => $lineData['quantity'],
                    'free_qty' => $lineData['free_qty'] ?? 0,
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
                    'cess_pct' => $calc['cess_rate'],
                    'cess_amount' => $calc['cess_amount'],
                    'total' => $calc['total_with_tax'],
                    'hsn_code' => $item->hsn_code,
                ]);

                $subtotal += $calc['amount'];
                $totalDiscount += $calc['discount_amount'];
                $totalSgst += $calc['sgst_amount'];
                $totalCgst += $calc['cgst_amount'];
                $totalIgst += $calc['igst_amount'];
                $totalCess += $calc['cess_amount'];
            }

            $taxableAmount = $subtotal - $totalDiscount;
            $totalBeforeRound = $taxableAmount + $totalSgst + $totalCgst + $totalIgst + $totalCess;
            $roundData = $this->taxService->roundOff($totalBeforeRound);
            $netAmount = $roundData['rounded_amount'];

            $purchase->update([
                'subtotal' => $subtotal,
                'discount_amount' => $totalDiscount,
                'taxable_amount' => $taxableAmount,
                'sgst_amount' => $totalSgst,
                'cgst_amount' => $totalCgst,
                'igst_amount' => $totalIgst,
                'cess_amount' => $totalCess,
                'round_off' => $roundData['round_off'],
                'total_amount' => $roundData['rounded_amount'],
                'net_amount' => $netAmount,
                'paid_amount' => $request->paid_amount ?? 0,
                'balance_amount' => $netAmount - ($request->paid_amount ?? 0),
            ]);

            $purchase->load('items');
            $this->inventoryService->processPurchaseStock($purchase);

            $purchase->load('client');
            $this->accountingService->postPurchaseInvoice($purchase);

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase invoice created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('items.item', 'items.color', 'items.size', 'client', 'billType', 'place');
        return view('purchases.show', compact('purchase'));
    }

    public function create_return()
    {
        return view('purchases.create');
    }

    protected function getNextInvoiceNo(): string
    {
        $last = Purchase::orderByDesc('id')->first();
        $lastNum = $last ? intval(preg_replace('/[^0-9]/', '', $last->invoice_no)) : 0;
        return 'PUR-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }
}
