<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PdcEntry extends Model
{
    protected $fillable = [
        'type', 'date', 'client_id', 'account_id', 'cheque_no', 'cheque_date',
        'bank_name', 'amount', 'status', 'cleared_date', 'narration', 'created_by',
    ];
    protected $casts = ['date' => 'date', 'cheque_date' => 'date', 'cleared_date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }
    public function account() { return $this->belongsTo(Account::class); }
}
