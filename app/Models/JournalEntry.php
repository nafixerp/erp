<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalEntry extends Model
{
    protected $fillable = [
        'date', 'voucher_type', 'voucher_no', 'account_id', 'debit', 'credit',
        'narration', 'ref_type', 'ref_id', 'contra_account_id', 'chq_no', 'chq_date',
        'created_by',
    ];

    protected $casts = ['date' => 'date', 'chq_date' => 'date'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function contraAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'contra_account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(JournalEntryItem::class);
    }
}
