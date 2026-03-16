<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankReconciliation extends Model
{
    protected $fillable = [
        'account_id', 'statement_date', 'statement_balance', 'book_balance',
        'difference', 'status', 'created_by',
    ];

    protected $casts = ['statement_date' => 'date'];

    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
    public function items(): HasMany { return $this->hasMany(BankReconciliationItem::class, 'reconciliation_id'); }
}
