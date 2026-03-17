<?php

namespace App\Http\Controllers;

use App\Models\DeliveryChallan;
use App\Models\DeliveryChallanItem;
use App\Models\Client;
use App\Models\Item;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryChallanController extends Controller
{
    public function index(Request $request)
    {
        $query = DeliveryChallan::with('client', 'place');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('challan_no', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }

        $challans = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        $clients = Client::where('active', true)->orderBy('name')->get();

        return view('delivery-challans.index', compact('challans', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $places = Place::where('active', true)->get();
        $nextNo = $this->getNextChallanNo();

        return view('delivery-challans.create', compact('clients', 'items', 'places', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
        ]);

        $challan = DB::transaction(function () use ($request) {
            $challan = DeliveryChallan::create([
                'date' => $request->date,
                'challan_no' => $request->challan_no ?: $this->getNextChallanNo(),
                'client_id' => $request->client_id,
                'place_id' => $request->place_id,
                'vehicle_no' => $request->vehicle_no,
                'transport' => $request->transport,
                'narration' => $request->narration,
                'status' => $request->status ?? 'draft',
                'sale_id' => $request->sale_id,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->items as $lineData) {
                DeliveryChallanItem::create([
                    'delivery_challan_id' => $challan->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'quantity' => $lineData['quantity'],
                    'rate' => $lineData['rate'] ?? 0,
                ]);
            }

            return $challan;
        });

        return redirect()->route('delivery-challans.show', $challan)->with('success', 'Delivery challan created successfully.');
    }

    public function show(DeliveryChallan $deliveryChallan)
    {
        $deliveryChallan->load('items.item', 'items.color', 'items.size', 'client', 'place');

        return view('delivery-challans.show', compact('deliveryChallan'));
    }

    public function edit(DeliveryChallan $deliveryChallan)
    {
        $deliveryChallan->load('items');
        $clients = Client::where('active', true)->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        $places = Place::where('active', true)->get();

        return view('delivery-challans.edit', compact('deliveryChallan', 'clients', 'items', 'places'));
    }

    public function update(Request $request, DeliveryChallan $deliveryChallan)
    {
        $request->validate([
            'date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
        ]);

        DB::transaction(function () use ($request, $deliveryChallan) {
            $deliveryChallan->update($request->only([
                'date', 'client_id', 'place_id', 'vehicle_no', 'transport',
                'narration', 'status', 'sale_id',
            ]));

            $deliveryChallan->items()->delete();

            foreach ($request->items as $lineData) {
                DeliveryChallanItem::create([
                    'delivery_challan_id' => $deliveryChallan->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'quantity' => $lineData['quantity'],
                    'rate' => $lineData['rate'] ?? 0,
                ]);
            }
        });

        return redirect()->route('delivery-challans.show', $deliveryChallan)->with('success', 'Delivery challan updated successfully.');
    }

    public function destroy(DeliveryChallan $deliveryChallan)
    {
        DB::transaction(function () use ($deliveryChallan) {
            $deliveryChallan->items()->delete();
            $deliveryChallan->delete();
        });

        return redirect()->route('delivery-challans.index')->with('success', 'Delivery challan deleted successfully.');
    }

    protected function getNextChallanNo(): string
    {
        $last = DeliveryChallan::orderByDesc('id')->first();
        $lastNum = $last ? intval(preg_replace('/[^0-9]/', '', $last->challan_no)) : 0;
        return 'DC-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }
}
