<?php

namespace App\Http\Controllers;

use App\Models\StockVerification;
use App\Models\StockVerificationItem;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = StockVerification::with('place');
        if ($request->filled('status')) $query->where('status', $request->status);
        $verifications = $query->orderByDesc('date')->paginate(25);
        return view('stock_verifications.index', compact('verifications'));
    }

    public function create()
    {
        $places = Place::where('active', true)->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        return view('stock_verifications.create', compact('places', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate(['date' => 'required|date', 'items' => 'required|array|min:1']);

        $verification = DB::transaction(function () use ($request) {
            $v = StockVerification::create([
                'date' => $request->date,
                'doc_no' => 'SV-' . str_pad(StockVerification::count() + 1, 6, '0', STR_PAD_LEFT),
                'place_id' => $request->place_id,
                'status' => 'draft',
                'remarks' => $request->remarks,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->items as $item) {
                $systemQty = ItemStock::where('item_id', $item['item_id'])
                    ->when($request->place_id, fn($q) => $q->where('place_id', $request->place_id))
                    ->sum('quantity');

                StockVerificationItem::create([
                    'verification_id' => $v->id,
                    'item_id' => $item['item_id'],
                    'system_qty' => $systemQty,
                    'physical_qty' => $item['physical_qty'] ?? 0,
                    'difference' => ($item['physical_qty'] ?? 0) - $systemQty,
                    'system_weight' => $item['system_weight'] ?? 0,
                    'physical_weight' => $item['physical_weight'] ?? 0,
                    'weight_difference' => ($item['physical_weight'] ?? 0) - ($item['system_weight'] ?? 0),
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }
            return $v;
        });

        return redirect()->route('stock-verifications.show', $verification)->with('success', __('messages.created'));
    }

    public function show(StockVerification $stockVerification)
    {
        $stockVerification->load('place', 'items.item');
        return view('stock_verifications.show', compact('stockVerification'));
    }

    public function approve(StockVerification $stockVerification)
    {
        DB::transaction(function () use ($stockVerification) {
            foreach ($stockVerification->items as $item) {
                if ($item->difference != 0) {
                    $stock = ItemStock::firstOrCreate(
                        ['item_id' => $item->item_id, 'place_id' => $stockVerification->place_id],
                        ['quantity' => 0, 'value' => 0]
                    );
                    $stock->quantity = $item->physical_qty;
                    $stock->save();
                }
            }
            $stockVerification->update(['status' => 'approved']);
        });

        return redirect()->route('stock-verifications.show', $stockVerification)->with('success', __('messages.approved'));
    }
}
