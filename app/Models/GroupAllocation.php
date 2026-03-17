<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupAllocation extends Model
{
    protected $fillable = ['date', 'doc_no', 'group_id', 'total_amount', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function group() { return $this->belongsTo(AccountGroup::class, 'group_id'); }
    public function items() { return $this->hasMany(GroupAllocationItem::class, 'allocation_id'); }
}
