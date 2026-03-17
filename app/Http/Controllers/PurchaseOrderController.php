<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Client;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::with('client');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $orders = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('purchase_orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'customer')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $nextNo = 'PO-' . str_pad((PurchaseOrder::count() + 1), 6, '0', STR_PAD_LEFT);

        return view('purchase_orders.create', compact('clients', 'items', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
        ]);

        $order = DB::transaction(function () use ($request) {
            $order = PurchaseOrder::create([
                'date' => $request->date,
                'order_no' => $request->order_no ?: ('PO-' . str_pad((PurchaseOrder::count() + 1), 6, '0', STR_PAD_LEFT)),
                'client_id' => $request->client_id,
                'expected_date' => $request->expected_date,
                'narration' => $request->narration,
                'status' => 'pending',
                'created_by' => auth()->id(),
            ]);

            $total = 0;
            foreach ($request->items as $lineData) {
                $amount = round(($lineData['quantity'] ?? 0) * ($lineData['rate'] ?? 0), 2);
                PurchaseOrderItem::create([
                    'purchase_order_id' => $order->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'unit_id' => Item::find($lineData['item_id'])?->unit_id,
                    'quantity' => $lineData['quantity'],
                    'rate' => $lineData['rate'],
                    'amount' => $amount,
                    'discount_pct' => $lineData['discount_pct'] ?? 0,
                    'status' => 'pending',
                ]);
                $total += $amount;
            }

            $order->update(['total_amount' => $total, 'subtotal' => $total]);
            return $order;
        });

        return redirect()->route('purchase-orders.show', $order)->with('success', 'Purchase order created.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('items.item', 'client');
        return view('purchase_orders.show', ['order' => $purchaseOrder]);
    }
}
