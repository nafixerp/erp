<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Client;
use App\Models\Item;
use App\Models\BillType;
use App\Models\Place;
use App\Models\Salesman;
use App\Services\AccountingService;
use App\Services\InventoryService;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService,
        protected InventoryService $inventoryService,
        protected TaxService $taxService,
    ) {}

    public function index(Request $request)
    {
        $query = Sale::with('client', 'billType')->where('status', '!=', 'cancelled');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $sales = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'vendor')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $billTypes = BillType::where('active', true)->get();
        $places = Place::where('active', true)->get();
        $salesmen = Salesman::where('active', true)->get();
        $nextNo = $this->getNextInvoiceNo();

        return view('sales.create', compact('clients', 'items', 'billTypes', 'places', 'salesmen', 'nextNo'));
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

        $sale = DB::transaction(function () use ($request) {
            $client = Client::with('stateInfo')->find($request->client_id);
            $isInterstate = $this->taxService->isInterstate($client->stateInfo?->code);

            $sale = Sale::create([
                'date' => $request->date,
                'invoice_no' => $request->invoice_no ?: $this->getNextInvoiceNo(),
                'bill_type_id' => $request->bill_type_id,
                'client_id' => $request->client_id,
                'salesman_id' => $request->salesman_id,
                'place_id' => $request->place_id,
                'client_gstin' => $client->gstin,
                'delivery_address' => $request->delivery_address,
                'payment_mode' => $request->payment_mode ?? 'credit',
                'narration' => $request->narration,
                'eway_bill' => $request->eway_bill,
                'vehicle_no' => $request->vehicle_no,
                'transport' => $request->transport,
                'po_no' => $request->po_no,
                'po_date' => $request->po_date,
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

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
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

            $tcsAmount = 0;
            if ($client->tcs_applicable) {
                $tcsAmount = $this->taxService->calculateTCS($roundData['rounded_amount']);
            }

            $netAmount = $roundData['rounded_amount'] + $tcsAmount;

            $sale->update([
                'subtotal' => $subtotal,
                'discount_amount' => $totalDiscount,
                'discount_pct' => $request->discount_pct ?? 0,
                'taxable_amount' => $taxableAmount,
                'sgst_amount' => $totalSgst,
                'cgst_amount' => $totalCgst,
                'igst_amount' => $totalIgst,
                'cess_amount' => $totalCess,
                'round_off' => $roundData['round_off'],
                'total_amount' => $roundData['rounded_amount'],
                'tcs_amount' => $tcsAmount,
                'net_amount' => $netAmount,
                'received_amount' => $request->received_amount ?? 0,
                'balance_amount' => $netAmount - ($request->received_amount ?? 0),
            ]);

            // Update inventory
            $sale->load('items');
            $this->inventoryService->processSaleStock($sale);

            // Post to journal (double-entry)
            $sale->load('client');
            $this->accountingService->postSalesInvoice($sale);

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Sales invoice created successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load('items.item', 'items.color', 'items.size', 'client', 'billType', 'salesman', 'place');
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load('items');
        $clients = Client::where('active', true)->where('type', '!=', 'vendor')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $billTypes = BillType::where('active', true)->get();
        $places = Place::where('active', true)->get();
        $salesmen = Salesman::where('active', true)->get();

        return view('sales.edit', compact('sale', 'clients', 'items', 'billTypes', 'places', 'salesmen'));
    }

    public function print(Sale $sale)
    {
        $sale->load('items.item', 'items.color', 'items.size', 'client', 'billType', 'salesman', 'place');
        $company = \App\Models\Company::first();
        return view('print.invoice', compact('sale', 'company'));
    }

    protected function getNextInvoiceNo(): string
    {
        $lastSale = Sale::orderByDesc('id')->first();
        $lastNum = $lastSale ? intval(preg_replace('/[^0-9]/', '', $lastSale->invoice_no)) : 0;
        return 'INV-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }
}
