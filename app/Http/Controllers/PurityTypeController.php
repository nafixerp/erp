<?php

namespace App\Http\Controllers;

use App\Models\PurityType;
use Illuminate\Http\Request;

class PurityTypeController extends Controller
{
    public function index()
    {
        $types = PurityType::orderBy('name')->paginate(25);
        return view('purity_types.index', compact('types'));
    }

    public function create() { return view('purity_types.create'); }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|unique:purity_types,code', 'name' => 'required', 'touch' => 'required|numeric']);
        PurityType::create($request->all());
        return redirect()->route('purity-types.index')->with('success', __('messages.created'));
    }

    public function edit(PurityType $purityType)
    {
        return view('purity_types.edit', ['type' => $purityType]);
    }

    public function update(Request $request, PurityType $purityType)
    {
        $request->validate(['code' => 'required|unique:purity_types,code,' . $purityType->id, 'name' => 'required']);
        $purityType->update($request->all());
        return redirect()->route('purity-types.index')->with('success', __('messages.updated'));
    }

    public function destroy(PurityType $purityType)
    {
        $purityType->delete();
        return redirect()->route('purity-types.index')->with('success', __('messages.deleted'));
    }
}
