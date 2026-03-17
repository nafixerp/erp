<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Client;
use App\Models\Item;
use App\Models\Salesman;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function __construct(protected TaxService $taxService) {}

    public function index(Request $request)
    {
        $query = Quotation::with('client', 'salesman');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('quotation_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $quotations = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('quotations.index', compact('quotations'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $salesmen = Salesman::where('active', true)->get();
        $nextNo = 'QTN-' . str_pad((Quotation::count() + 1), 6, '0', STR_PAD_LEFT);

        return view('quotations.create', compact('clients', 'items', 'salesmen', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
        ]);

        $quotation = DB::transaction(function () use ($request) {
            $quotation = Quotation::create([
                'date' => $request->date,
                'quotation_no' => $request->quotation_no ?: ('QTN-' . str_pad((Quotation::count() + 1), 6, '0', STR_PAD_LEFT)),
                'client_id' => $request->client_id,
                'salesman_id' => $request->salesman_id,
                'valid_until' => $request->valid_until,
                'subject' => $request->subject,
                'header_notes' => $request->header_notes,
                'footer_notes' => $request->footer_notes,
                'terms' => $request->terms,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            $subtotal = 0;
            $totalTax = 0;
            $totalDiscount = 0;

            foreach ($request->items as $lineData) {
                $item = Item::find($lineData['item_id']);
                $qty = $lineData['quantity'];
                $rate = $lineData['rate'];
                $discPct = $lineData['discount_pct'] ?? 0;
                $amount = round($qty * $rate, 2);
                $discAmt = round($amount * $discPct / 100, 2);
                $taxableAmt = $amount - $discAmt;
                $tax = $this->taxService->calculateTax($taxableAmt, $item->tax_group_id);

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'unit_id' => $item->unit_id,
                    'quantity' => $qty,
                    'rate' => $rate,
                    'amount' => $amount,
                    'discount_pct' => $discPct,
                    'discount_amount' => $discAmt,
                    'taxable_amount' => $taxableAmt,
                    'tax_amount' => $tax['total_tax'],
                    'total' => $tax['total_with_tax'],
                ]);

                $subtotal += $amount;
                $totalDiscount += $discAmt;
                $totalTax += $tax['total_tax'];
            }

            $quotation->update([
                'subtotal' => $subtotal,
                'discount_amount' => $totalDiscount,
                'tax_amount' => $totalTax,
                'total_amount' => $subtotal - $totalDiscount + $totalTax,
            ]);

            return $quotation;
        });

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation created.');
    }

    public function show(Quotation $quotation)
    {
        $quotation->load('items.item', 'client', 'salesman');
        return view('quotations.show', compact('quotation'));
    }
}
