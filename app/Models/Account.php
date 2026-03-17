<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = [
        'name', 'alias', 'group_id', 'opening_balance', 'opening_type',
        'current_balance', 'balance_type', 'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(AccountGroup::class, 'group_id');
    }

    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class, 'account_id');
    }

    public function client(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Client::class, 'account_id');
    }

    public function getBalanceAttribute(): float
    {
        $debits = $this->journalEntries()->sum('debit');
        $credits = $this->journalEntries()->sum('credit');
        return $debits - $credits + ($this->opening_type === 'Dr' ? $this->opening_balance : -$this->opening_balance);
    }
}
