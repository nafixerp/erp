<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseVoucher extends Model
{
    protected $fillable = ['date', 'voucher_no', 'account_id', 'paid_from_account_id', 'amount', 'payment_mode', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function account() { return $this->belongsTo(Account::class); }
    public function paidFromAccount() { return $this->belongsTo(Account::class, 'paid_from_account_id'); }
}
