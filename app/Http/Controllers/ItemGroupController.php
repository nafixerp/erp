<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use Illuminate\Http\Request;

class ItemGroupController extends Controller
{
    public function index()
    {
        $groups = ItemGroup::withCount('items')->orderBy('position')->paginate(25);
        return view('item_groups.index', compact('groups'));
    }

    public function create()
    {
        return view('item_groups.create');
    }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|unique:item_groups,code', 'name' => 'required']);
        ItemGroup::create($request->all());
        return redirect()->route('item-groups.index')->with('success', __('messages.created'));
    }

    public function edit(ItemGroup $itemGroup)
    {
        return view('item_groups.edit', ['group' => $itemGroup]);
    }

    public function update(Request $request, ItemGroup $itemGroup)
    {
        $request->validate(['code' => 'required|unique:item_groups,code,' . $itemGroup->id, 'name' => 'required']);
        $itemGroup->update($request->all());
        return redirect()->route('item-groups.index')->with('success', __('messages.updated'));
    }

    public function destroy(ItemGroup $itemGroup)
    {
        if ($itemGroup->items()->exists()) {
            return back()->with('error', __('messages.cannot_delete_in_use'));
        }
        $itemGroup->delete();
        return redirect()->route('item-groups.index')->with('success', __('messages.deleted'));
    }
}
