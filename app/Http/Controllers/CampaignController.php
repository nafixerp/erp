<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Client;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::withCount('recipients')->orderByDesc('created_at')->paginate(25);
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('name')->get();
        return view('campaigns.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'type' => 'required|in:sms,whatsapp,email']);

        $campaign = Campaign::create(array_merge($request->except('client_ids'), ['created_by' => auth()->id()]));

        foreach ($request->client_ids ?? [] as $clientId) {
            CampaignRecipient::create(['campaign_id' => $campaign->id, 'client_id' => $clientId]);
        }

        return redirect()->route('campaigns.show', $campaign)->with('success', __('messages.created'));
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('recipients.client');
        return view('campaigns.show', compact('campaign'));
    }
}
