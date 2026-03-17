<?php

namespace App\Http\Controllers;

use App\Models\ItemAdjustment;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemAdjustmentController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index(Request $request)
    {
        $query = ItemAdjustment::with('fromItem', 'toItem');
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $adjustments = $query->orderByDesc('date')->paginate(25);
        return view('item_adjustments.index', compact('adjustments'));
    }

    public function create()
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        return view('item_adjustments.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'from_item_id' => 'required|exists:items,id',
            'to_item_id' => 'required|exists:items,id',
        ]);

        DB::transaction(function () use ($request) {
            $adj = ItemAdjustment::create(array_merge($request->all(), [
                'doc_no' => 'ADJ-' . str_pad(ItemAdjustment::count() + 1, 6, '0', STR_PAD_LEFT),
                'created_by' => auth()->id(),
            ]));

            if ($request->from_qty > 0 || $request->from_weight > 0) {
                $this->inventoryService->updateStock($request->from_item_id, -($request->from_qty ?? 0));
            }
            if ($request->to_qty > 0 || $request->to_weight > 0) {
                $this->inventoryService->updateStock($request->to_item_id, $request->to_qty ?? 0);
            }
        });

        return redirect()->route('item-adjustments.index')->with('success', __('messages.created'));
    }

    public function show(ItemAdjustment $itemAdjustment)
    {
        $itemAdjustment->load('fromItem', 'toItem');
        return view('item_adjustments.show', compact('itemAdjustment'));
    }
}
