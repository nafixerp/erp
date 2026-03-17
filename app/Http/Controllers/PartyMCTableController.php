<?php

namespace App\Http\Controllers;

use App\Models\PartyMCTable;
use App\Models\Client;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartyMCTableController extends Controller
{
    public function index(Request $request)
    {
        $query = PartyMCTable::query();
        if ($request->filled('party_code')) $query->where('party_code', $request->party_code);
        $entries = $query->orderBy('party_code')->orderBy('item_code')->paginate(25);
        $clients = Client::where('active', true)->orderBy('name')->get();
        return view('party_mc_table.index', compact('entries', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        return view('party_mc_table.create', compact('clients', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate(['party_code' => 'required', 'item_code' => 'required']);
        PartyMCTable::create($request->all());
        return redirect()->route('party-mc-table.index')->with('success', __('messages.created'));
    }

    public function edit(PartyMCTable $partyMcTable)
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();
        return view('party_mc_table.edit', compact('partyMcTable', 'clients', 'items'));
    }

    public function update(Request $request, PartyMCTable $partyMcTable)
    {
        $partyMcTable->update($request->all());
        return redirect()->route('party-mc-table.index')->with('success', __('messages.updated'));
    }

    public function destroy(PartyMCTable $partyMcTable)
    {
        $partyMcTable->delete();
        return redirect()->route('party-mc-table.index')->with('success', __('messages.deleted'));
    }
}
