<?php

namespace App\Http\Controllers;

use App\Models\OtherItem;
use App\Models\OtherItemTransaction;
use Illuminate\Http\Request;

class OtherItemController extends Controller
{
    public function index()
    {
        $items = OtherItem::orderBy('name')->paginate(25);
        return view('other_items.index', compact('items'));
    }

    public function create() { return view('other_items.create'); }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|unique:other_items,code', 'name' => 'required']);
        OtherItem::create($request->all());
        return redirect()->route('other-items.index')->with('success', __('messages.created'));
    }

    public function show(OtherItem $otherItem)
    {
        $transactions = OtherItemTransaction::where('other_item_id', $otherItem->id)->orderByDesc('date')->paginate(25);
        return view('other_items.show', compact('otherItem', 'transactions'));
    }

    public function edit(OtherItem $otherItem) { return view('other_items.edit', compact('otherItem')); }

    public function update(Request $request, OtherItem $otherItem)
    {
        $otherItem->update($request->all());
        return redirect()->route('other-items.index')->with('success', __('messages.updated'));
    }

    public function destroy(OtherItem $otherItem)
    {
        if ($otherItem->transactions()->exists()) {
            return back()->with('error', __('messages.cannot_delete_in_use'));
        }
        $otherItem->delete();
        return redirect()->route('other-items.index')->with('success', __('messages.deleted'));
    }
}
