<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\RepairItem;
use App\Models\RepairComplaint;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepairController extends Controller
{
    public function index(Request $request)
    {
        $query = Repair::with('client');
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $repairs = $query->orderByDesc('date')->paginate(25);
        return view('repairs.index', compact('repairs'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        $parts = RepairComplaint::orderBy('part')->get();
        return view('repairs.create', compact('clients', 'parts'));
    }

    public function store(Request $request)
    {
        $request->validate(['date' => 'required|date', 'client_id' => 'required|exists:clients,id']);

        $repair = DB::transaction(function () use ($request) {
            $repair = Repair::create(array_merge($request->except('items'), [
                'doc_no' => 'RPR-' . str_pad(Repair::count() + 1, 6, '0', STR_PAD_LEFT),
                'created_by' => auth()->id(),
            ]));

            $total = 0;
            foreach ($request->items ?? [] as $item) {
                RepairItem::create(array_merge($item, ['repair_id' => $repair->id]));
                $total += (float) ($item['amount'] ?? 0);
            }
            $repair->update(['total_amount' => $total]);
            return $repair;
        });

        return redirect()->route('repairs.show', $repair)->with('success', __('messages.created'));
    }

    public function show(Repair $repair)
    {
        $repair->load('client', 'items');
        return view('repairs.show', compact('repair'));
    }

    public function edit(Repair $repair)
    {
        $repair->load('items');
        $clients = Client::where('active', true)->orderBy('name')->get();
        $parts = RepairComplaint::orderBy('part')->get();
        return view('repairs.edit', compact('repair', 'clients', 'parts'));
    }

    public function update(Request $request, Repair $repair)
    {
        DB::transaction(function () use ($request, $repair) {
            $repair->update($request->except('items'));
            $repair->items()->delete();
            $total = 0;
            foreach ($request->items ?? [] as $item) {
                RepairItem::create(array_merge($item, ['repair_id' => $repair->id]));
                $total += (float) ($item['amount'] ?? 0);
            }
            $repair->update(['total_amount' => $total]);
        });
        return redirect()->route('repairs.show', $repair)->with('success', __('messages.updated'));
    }
}
