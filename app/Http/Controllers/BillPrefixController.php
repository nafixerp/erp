<?php

namespace App\Http\Controllers;

use App\Models\BillPrefix;
use Illuminate\Http\Request;

class BillPrefixController extends Controller
{
    public function index()
    {
        $prefixes = BillPrefix::paginate(25);
        return view('bill_prefixes.index', compact('prefixes'));
    }

    public function create() { return view('bill_prefixes.create'); }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|unique:bill_prefixes,code', 'name' => 'required']);
        BillPrefix::create($request->all());
        return redirect()->route('bill-prefixes.index')->with('success', __('messages.created'));
    }

    public function edit(BillPrefix $billPrefix)
    {
        return view('bill_prefixes.edit', ['prefix' => $billPrefix]);
    }

    public function update(Request $request, BillPrefix $billPrefix)
    {
        $billPrefix->update($request->all());
        return redirect()->route('bill-prefixes.index')->with('success', __('messages.updated'));
    }

    public function destroy(BillPrefix $billPrefix)
    {
        $billPrefix->delete();
        return redirect()->route('bill-prefixes.index')->with('success', __('messages.deleted'));
    }
}
