<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherItemTransaction extends Model
{
    protected $fillable = ['date', 'doc_no', 'type', 'other_item_id', 'quantity', 'rate', 'amount', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function otherItem() { return $this->belongsTo(OtherItem::class); }
}
