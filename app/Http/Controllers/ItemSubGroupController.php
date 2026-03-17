<?php

namespace App\Http\Controllers;

use App\Models\ItemSubGroup;
use App\Models\ItemGroup;
use Illuminate\Http\Request;

class ItemSubGroupController extends Controller
{
    public function index()
    {
        $subGroups = ItemSubGroup::with('group')->paginate(25);
        return view('item_sub_groups.index', compact('subGroups'));
    }

    public function create()
    {
        $groups = ItemGroup::orderBy('name')->get();
        return view('item_sub_groups.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|unique:item_sub_groups,code', 'name' => 'required']);
        ItemSubGroup::create($request->all());
        return redirect()->route('item-sub-groups.index')->with('success', __('messages.created'));
    }

    public function edit(ItemSubGroup $itemSubGroup)
    {
        $groups = ItemGroup::orderBy('name')->get();
        return view('item_sub_groups.edit', ['subGroup' => $itemSubGroup, 'groups' => $groups]);
    }

    public function update(Request $request, ItemSubGroup $itemSubGroup)
    {
        $request->validate(['code' => 'required|unique:item_sub_groups,code,' . $itemSubGroup->id, 'name' => 'required']);
        $itemSubGroup->update($request->all());
        return redirect()->route('item-sub-groups.index')->with('success', __('messages.updated'));
    }

    public function destroy(ItemSubGroup $itemSubGroup)
    {
        $itemSubGroup->delete();
        return redirect()->route('item-sub-groups.index')->with('success', __('messages.deleted'));
    }
}
