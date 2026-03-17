<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAdvance extends Model
{
    protected $fillable = ['date', 'sales_order_id', 'amount', 'payment_mode', 'account_id', 'receipt_no', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function salesOrder() { return $this->belongsTo(SalesOrder::class); }
    public function account() { return $this->belongsTo(Account::class); }
}
