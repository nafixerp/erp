<?php

namespace App\Http\Controllers;

use App\Models\RateHistory;
use App\Services\GeneralSettingsService;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function __construct(protected GeneralSettingsService $settings) {}

    public function index()
    {
        $rates = $this->settings->getAllRates();
        $history = RateHistory::orderByDesc('date')->orderByDesc('time')->limit(50)->get();
        return view('rates.index', compact('rates', 'history'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'rates' => 'required|array',
            'rates.*' => 'numeric|min:0',
        ]);

        foreach ($request->rates as $key => $value) {
            if ($value !== null && $value != $this->settings->getRate($key)) {
                $this->settings->setRate($key, (float) $value);
            }
        }

        return redirect()->route('rates.index')->with('success', __('messages.rates_updated'));
    }

    public function history(Request $request)
    {
        $query = RateHistory::orderByDesc('date')->orderByDesc('time');
        if ($request->filled('rate_type')) $query->where('rate_type', $request->rate_type);
        if ($request->filled('from_date')) $query->where('date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->where('date', '<=', $request->to_date);
        $history = $query->paginate(50);
        return view('rates.history', compact('history'));
    }
}
