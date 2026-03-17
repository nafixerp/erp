<?php

namespace App\Http\Controllers;

use App\Models\RefineryEntry;
use App\Models\RefineryItem;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefineryController extends Controller
{
    public function index(Request $request)
    {
        $query = RefineryEntry::with('client');
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $entries = $query->orderByDesc('date')->paginate(25);
        return view('refinery.index', compact('entries'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        return view('refinery.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate(['date' => 'required|date', 'client_id' => 'required|exists:clients,id']);

        $entry = DB::transaction(function () use ($request) {
            $entry = RefineryEntry::create(array_merge($request->except('items'), [
                'doc_no' => 'REF-' . str_pad(RefineryEntry::count() + 1, 6, '0', STR_PAD_LEFT),
                'created_by' => auth()->id(),
            ]));

            $totalIssued = 0;
            $totalReceived = 0;
            foreach ($request->items ?? [] as $item) {
                $pureWeight = round(($item['weight'] ?? 0) * ($item['touch'] ?? 0) / 100, 3);
                RefineryItem::create(array_merge($item, [
                    'refinery_id' => $entry->id,
                    'pure_weight' => $pureWeight,
                ]));
                $totalIssued += (float) ($item['weight'] ?? 0);
            }
            $entry->update(['total_issued_weight' => $totalIssued]);
            return $entry;
        });

        return redirect()->route('refinery.show', $entry)->with('success', __('messages.created'));
    }

    public function show(RefineryEntry $refinery)
    {
        $refinery->load('client', 'items');
        return view('refinery.show', compact('refinery'));
    }
}
