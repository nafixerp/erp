<?php

namespace App\Http\Controllers;

use App\Models\WastageTable;
use App\Models\Item;
use App\Models\PurityType;
use Illuminate\Http\Request;

class WastageTableController extends Controller
{
    public function index(Request $request)
    {
        $query = WastageTable::query();
        if ($request->filled('item_code')) $query->where('item_code', $request->item_code);
        $entries = $query->orderBy('item_code')->orderBy('weight_from')->paginate(25);
        $items = Item::where('active', true)->orderBy('name')->get();
        return view('wastage_table.index', compact('entries', 'items'));
    }

    public function create()
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $purities = PurityType::orderBy('name')->get();
        return view('wastage_table.create', compact('items', 'purities'));
    }

    public function store(Request $request)
    {
        $request->validate(['item_code' => 'required', 'weight_from' => 'required|numeric', 'weight_to' => 'required|numeric']);
        WastageTable::create($request->all());
        return redirect()->route('wastage-table.index')->with('success', __('messages.created'));
    }

    public function edit(WastageTable $wastageTable)
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $purities = PurityType::orderBy('name')->get();
        return view('wastage_table.edit', compact('wastageTable', 'items', 'purities'));
    }

    public function update(Request $request, WastageTable $wastageTable)
    {
        $wastageTable->update($request->all());
        return redirect()->route('wastage-table.index')->with('success', __('messages.updated'));
    }

    public function destroy(WastageTable $wastageTable)
    {
        $wastageTable->delete();
        return redirect()->route('wastage-table.index')->with('success', __('messages.deleted'));
    }
}
