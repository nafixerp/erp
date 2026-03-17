<?php

namespace App\Http\Controllers;

use App\Models\StockTypeModel;
use Illuminate\Http\Request;

class StockTypeController extends Controller
{
    public function index()
    {
        $types = StockTypeModel::orderBy('name')->paginate(25);
        return view('stock_types.index', compact('types'));
    }

    public function create() { return view('stock_types.create'); }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|unique:stock_types,code', 'name' => 'required']);
        if ($request->is_default) StockTypeModel::where('is_default', true)->update(['is_default' => false]);
        StockTypeModel::create($request->all());
        return redirect()->route('stock-types.index')->with('success', __('messages.created'));
    }

    public function edit(StockTypeModel $stockType)
    {
        return view('stock_types.edit', ['type' => $stockType]);
    }

    public function update(Request $request, StockTypeModel $stockType)
    {
        if ($request->is_default) StockTypeModel::where('is_default', true)->where('id', '!=', $stockType->id)->update(['is_default' => false]);
        $stockType->update($request->all());
        return redirect()->route('stock-types.index')->with('success', __('messages.updated'));
    }

    public function destroy(StockTypeModel $stockType)
    {
        $stockType->delete();
        return redirect()->route('stock-types.index')->with('success', __('messages.deleted'));
    }
}
