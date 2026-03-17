<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillwiseAllocation extends Model
{
    protected $fillable = ['billwise_entry_id', 'bill_type', 'bill_no', 'bill_date', 'bill_amount', 'pending_amount', 'allocated_amount'];
    protected $casts = ['bill_date' => 'date'];

    public function entry() { return $this->belongsTo(BillwiseEntry::class, 'billwise_entry_id'); }
}
