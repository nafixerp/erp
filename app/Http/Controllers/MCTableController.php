<?php

namespace App\Http\Controllers;

use App\Models\MCTable;
use App\Models\Item;
use App\Models\PurityType;
use Illuminate\Http\Request;

class MCTableController extends Controller
{
    public function index(Request $request)
    {
        $query = MCTable::query();
        if ($request->filled('item_code')) $query->where('item_code', $request->item_code);
        $entries = $query->orderBy('item_code')->orderBy('weight_from')->paginate(25);
        $items = Item::where('active', true)->orderBy('name')->get();
        return view('mc_table.index', compact('entries', 'items'));
    }

    public function create()
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $purities = PurityType::orderBy('name')->get();
        return view('mc_table.create', compact('items', 'purities'));
    }

    public function store(Request $request)
    {
        $request->validate(['item_code' => 'required', 'weight_from' => 'required|numeric', 'weight_to' => 'required|numeric']);
        MCTable::create($request->all());
        return redirect()->route('mc-table.index')->with('success', __('messages.created'));
    }

    public function edit(MCTable $mcTable)
    {
        $items = Item::where('active', true)->orderBy('name')->get();
        $purities = PurityType::orderBy('name')->get();
        return view('mc_table.edit', compact('mcTable', 'items', 'purities'));
    }

    public function update(Request $request, MCTable $mcTable)
    {
        $mcTable->update($request->all());
        return redirect()->route('mc-table.index')->with('success', __('messages.updated'));
    }

    public function destroy(MCTable $mcTable)
    {
        $mcTable->delete();
        return redirect()->route('mc-table.index')->with('success', __('messages.deleted'));
    }
}
