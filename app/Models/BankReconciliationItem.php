<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankReconciliationItem extends Model
{
    protected $fillable = ['reconciliation_id', 'journal_entry_id', 'is_reconciled', 'clearance_date'];

    protected $casts = ['is_reconciled' => 'boolean', 'clearance_date' => 'date'];

    public function reconciliation(): BelongsTo { return $this->belongsTo(BankReconciliation::class); }
    public function journalEntry(): BelongsTo { return $this->belongsTo(JournalEntry::class); }
}
