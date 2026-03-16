<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'name', 'alias', 'type', 'address1', 'address2', 'address3', 'city', 'state',
        'pincode', 'phone', 'mobile', 'email', 'gstin', 'pan', 'aadhar',
        'account_id', 'group_id', 'route_id', 'salesman_id', 'rate_type_id', 'state_id',
        'credit_limit', 'credit_days', 'opening_balance', 'opening_type',
        'discount_pct', 'tcs_applicable', 'active', 'notes',
    ];

    protected $casts = ['active' => 'boolean', 'tcs_applicable' => 'boolean'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ClientGroup::class, 'group_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(ClientRoute::class, 'route_id');
    }

    public function salesman(): BelongsTo
    {
        return $this->belongsTo(Salesman::class);
    }

    public function rateType(): BelongsTo
    {
        return $this->belongsTo(RateType::class);
    }

    public function stateInfo(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
