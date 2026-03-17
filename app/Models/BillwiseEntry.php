<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillwiseEntry extends Model
{
    protected $fillable = [
        'type', 'date', 'client_id', 'receipt_no', 'total_amount',
        'payment_mode', 'account_id', 'cheque_no', 'cheque_date', 'narration', 'created_by',
    ];
    protected $casts = ['date' => 'date', 'cheque_date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }
    public function account() { return $this->belongsTo(Account::class); }
    public function allocations() { return $this->hasMany(BillwiseAllocation::class, 'billwise_entry_id'); }
}
