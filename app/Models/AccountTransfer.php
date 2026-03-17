<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountTransfer extends Model
{
    protected $fillable = ['date', 'doc_no', 'transfer_type', 'from_account_id', 'to_account_id', 'amount', 'weight', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function fromAccount() { return $this->belongsTo(Account::class, 'from_account_id'); }
    public function toAccount() { return $this->belongsTo(Account::class, 'to_account_id'); }
}
