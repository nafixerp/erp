<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientGroup;
use App\Models\ClientRoute;
use App\Models\Account;
use App\Models\AccountGroup;
use App\Models\RateType;
use App\Models\Salesman;
use App\Models\State;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with('group', 'route', 'salesman', 'account');

        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('group_id')) $query->where('group_id', $request->group_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('gstin', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%")
                  ->orWhere('mobile', 'like', "%{$request->search}%");
            });
        }

        $clients = $query->orderBy('name')->paginate(25);
        $groups = ClientGroup::orderBy('name')->get();

        return view('clients.index', compact('clients', 'groups'));
    }

    public function create()
    {
        $groups = ClientGroup::orderBy('name')->get();
        $routes = ClientRoute::orderBy('name')->get();
        $rateTypes = RateType::where('active', true)->get();
        $salesmen = Salesman::where('active', true)->get();
        $states = State::orderBy('name')->get();

        return view('clients.create', compact('groups', 'routes', 'rateTypes', 'salesmen', 'states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'type' => 'required|in:customer,vendor,both',
        ]);

        // Auto-create account for client
        $accountGroupType = $request->type === 'vendor' ? 'Sundry Creditors' : 'Sundry Debtors';
        $accountGroup = AccountGroup::where('type', $accountGroupType)->first();

        $account = null;
        if ($accountGroup) {
            $account = Account::create([
                'name' => $request->name,
                'group_id' => $accountGroup->id,
                'opening_balance' => $request->opening_balance ?? 0,
                'opening_type' => $request->opening_type ?? 'Dr',
                'current_balance' => $request->opening_balance ?? 0,
                'balance_type' => $request->opening_type ?? 'Dr',
            ]);
        }

        $client = Client::create(array_merge(
            $request->only([
                'name', 'alias', 'type', 'address1', 'address2', 'address3',
                'city', 'state', 'pincode', 'phone', 'mobile', 'email',
                'gstin', 'pan', 'aadhar', 'group_id', 'route_id', 'salesman_id',
                'rate_type_id', 'state_id', 'credit_limit', 'credit_days',
                'opening_balance', 'opening_type', 'discount_pct', 'notes',
            ]),
            ['account_id' => $account?->id, 'tcs_applicable' => $request->boolean('tcs_applicable')]
        ));

        return redirect()->route('clients.show', $client)->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $client->load('group', 'route', 'salesman', 'account', 'stateInfo');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $groups = ClientGroup::orderBy('name')->get();
        $routes = ClientRoute::orderBy('name')->get();
        $rateTypes = RateType::where('active', true)->get();
        $salesmen = Salesman::where('active', true)->get();
        $states = State::orderBy('name')->get();

        return view('clients.edit', compact('client', 'groups', 'routes', 'rateTypes', 'salesmen', 'states'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:200',
        ]);

        $client->update(array_merge(
            $request->only([
                'name', 'alias', 'type', 'address1', 'address2', 'address3',
                'city', 'state', 'pincode', 'phone', 'mobile', 'email',
                'gstin', 'pan', 'aadhar', 'group_id', 'route_id', 'salesman_id',
                'rate_type_id', 'state_id', 'credit_limit', 'credit_days',
                'discount_pct', 'notes', 'active',
            ]),
            ['tcs_applicable' => $request->boolean('tcs_applicable')]
        ));

        // Update account name if linked
        if ($client->account) {
            $client->account->update(['name' => $request->name]);
        }

        return redirect()->route('clients.show', $client)->with('success', 'Client updated successfully.');
    }
}
