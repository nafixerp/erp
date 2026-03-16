<?php

namespace App\Http\Controllers;

use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Item;
use App\Models\Place;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
    ) {}

    public function index(Request $request)
    {
        $query = StockTransfer::with('fromPlace', 'toPlace');

        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        if ($request->filled('from_place_id')) $query->where('from_place_id', $request->from_place_id);
        if ($request->filled('to_place_id')) $query->where('to_place_id', $request->to_place_id);
        if ($request->filled('search')) {
            $query->where('transfer_no', 'like', "%{$request->search}%");
        }

        $transfers = $query->orderByDesc('date')->orderByDesc('id')->paginate(25);
        $places = Place::where('active', true)->orderBy('name')->get();
        return view('transfers.index', compact('transfers', 'places'));
    }

    public function create()
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $places = Place::where('active', true)->orderBy('name')->get();
        $nextNo = $this->getNextTransferNo();

        return view('transfers.create', compact('items', 'places', 'nextNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'from_place_id' => 'required|exists:places,id',
            'to_place_id' => 'required|exists:places,id|different:from_place_id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
        ]);

        $transfer = DB::transaction(function () use ($request) {
            $transfer = StockTransfer::create([
                'date' => $request->date,
                'transfer_no' => $request->transfer_no ?: $this->getNextTransferNo(),
                'from_place_id' => $request->from_place_id,
                'to_place_id' => $request->to_place_id,
                'narration' => $request->narration,
                'status' => 'confirmed',
                'created_by' => auth()->id(),
            ]);

            foreach ($request->items as $lineData) {
                $item = Item::find($lineData['item_id']);

                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'item_id' => $lineData['item_id'],
                    'color_id' => $lineData['color_id'] ?? null,
                    'size_id' => $lineData['size_id'] ?? null,
                    'quantity' => $lineData['quantity'],
                    'rate' => $lineData['rate'] ?? 0,
                    'unit_id' => $item->unit_id,
                ]);
            }

            // Process stock transfer (deduct from source, add to destination)
            $transfer->load('items');
            $this->inventoryService->transferStock($transfer);

            return $transfer;
        });

        return redirect()->route('transfers.show', $transfer)->with('success', 'Stock transfer created successfully.');
    }

    public function show(StockTransfer $transfer)
    {
        $transfer->load('items.item', 'fromPlace', 'toPlace');
        return view('transfers.show', compact('transfer'));
    }

    protected function getNextTransferNo(): string
    {
        $last = StockTransfer::orderByDesc('id')->first();
        $lastNum = $last ? intval(preg_replace('/[^0-9]/', '', $last->transfer_no)) : 0;
        return 'TRF-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
    }
}
