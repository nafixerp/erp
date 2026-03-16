<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collection extends Model
{
    protected $fillable = [
        'date', 'receipt_no', 'client_id', 'account_id', 'payment_mode',
        'amount', 'discount', 'cheque_no', 'cheque_date', 'bank_name',
        'upi_ref', 'narration', 'status', 'created_by',
    ];

    protected $casts = ['date' => 'date', 'cheque_date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
}
