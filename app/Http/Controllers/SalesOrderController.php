<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Client;
use App\Models\Item;
use App\Models\Salesman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = SalesOrder::with('client', 'salesman');

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $orders = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        return view('sales_orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->where('type', '!=', 'vendor')->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $salesmen = Salesman::where('active', true)->get();
        $nextNo = 'SO-' . str_pad((SalesOrder::count() + 1), 6, '0', STR_PAD_LEFT);

        return view('sales_orders.create', compact('clients', 'items', 'salesmen', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
        ]);

        $order = DB::transaction(function () use ($request) {
            $order = SalesOrder::create([
                'date' => $request->date,
                'order_no' => $request->order_no ?: ('SO-' . str_pad((SalesOrder::count() + 1), 6, '0', STR_PAD_LEFT)),
                'client_id' => $request->client_id,
                'salesman_id' => $request->salesman_id,
                'delivery_date' => $request->delivery_date,
                'narration' => $request->narration,
                'status' => 'pending',
                'created_by' => auth()->id(),
            ]);

            $total = 0;
            foreach ($request->items as $lineData) {
                $amount = round(($lineData['quantity'] ?? 0) * ($lineData['rate'] ?? 0), 2);
                SalesOrderItem::create([
                    'sales_order_id' => $order->id,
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

        return redirect()->route('sales-orders.show', $order)->with('success', 'Sales order created.');
    }

    public function show(SalesOrder $salesOrder)
    {
        $salesOrder->load('items.item', 'client', 'salesman');
        return view('sales_orders.show', ['order' => $salesOrder]);
    }
}
