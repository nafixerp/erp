<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupAllocationItem extends Model
{
    protected $fillable = ['allocation_id', 'account_id', 'amount'];

    public function allocation() { return $this->belongsTo(GroupAllocation::class, 'allocation_id'); }
    public function account() { return $this->belongsTo(Account::class); }
}
