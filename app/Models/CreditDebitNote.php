<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditDebitNote extends Model
{
    protected $table = 'credit_debit_notes';

    protected $fillable = [
        'type', 'date', 'note_no', 'client_id', 'account_id',
        'amount', 'sgst_amount', 'cgst_amount', 'igst_amount', 'total_amount',
        'reason', 'original_invoice', 'status', 'created_by',
    ];

    protected $casts = ['date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
}
