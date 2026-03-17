<?php

namespace App\Http\Controllers;

use App\Models\Barcode;
use App\Models\Item;
use App\Models\PurityType;
use App\Models\StockTypeModel;
use App\Models\Counter;
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    public function index(Request $request)
    {
        $query = Barcode::query();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('item_code')) $query->where('item_code', $request->item_code);
        if ($request->filled('search')) {
            $query->where(fn($q) => $q->where('barcode_no', 'like', "%{$request->search}%")
                ->orWhere('item_name', 'like', "%{$request->search}%"));
        }
        $barcodes = $query->orderByDesc('id')->paginate(25);
        return view('barcodes.index', compact('barcodes'));
    }

    public function create()
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $purities = PurityType::orderBy('name')->get();
        $stockTypes = StockTypeModel::orderBy('name')->get();
        $counters = Counter::orderBy('name')->get();
        return view('barcodes.create', compact('items', 'purities', 'stockTypes', 'counters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_code' => 'required',
            'gross_weight' => 'required|numeric|min:0',
        ]);

        $barcode = Barcode::create(array_merge($request->all(), [
            'barcode_no' => $request->barcode_no ?: $this->generateBarcodeNo(),
            'net_weight' => ($request->gross_weight ?? 0) - ($request->stone_weight ?? 0),
            'created_by' => auth()->id(),
        ]));

        return redirect()->route('barcodes.index')->with('success', __('messages.barcode_created'));
    }

    public function show(Barcode $barcode)
    {
        return view('barcodes.show', compact('barcode'));
    }

    public function multiCreate()
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $purities = PurityType::orderBy('name')->get();
        $stockTypes = StockTypeModel::orderBy('name')->get();
        $counters = Counter::orderBy('name')->get();
        return view('barcodes.multi_create', compact('items', 'purities', 'stockTypes', 'counters'));
    }

    public function multiStore(Request $request)
    {
        $request->validate(['entries' => 'required|array|min:1']);

        foreach ($request->entries as $entry) {
            Barcode::create(array_merge($entry, [
                'barcode_no' => $entry['barcode_no'] ?? $this->generateBarcodeNo(),
                'net_weight' => ($entry['gross_weight'] ?? 0) - ($entry['stone_weight'] ?? 0),
                'created_by' => auth()->id(),
            ]));
        }

        return redirect()->route('barcodes.index')->with('success', __('messages.barcodes_created'));
    }

    protected function generateBarcodeNo(): string
    {
        $last = Barcode::orderByDesc('id')->first();
        $num = $last ? intval(preg_replace('/[^0-9]/', '', $last->barcode_no)) + 1 : 1;
        return 'BC' . str_pad($num, 8, '0', STR_PAD_LEFT);
    }
}
