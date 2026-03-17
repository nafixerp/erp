<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemAdjustment extends Model
{
    protected $fillable = [
        'date', 'doc_no', 'adj_type', 'from_item_id', 'from_weight', 'from_qty',
        'to_item_id', 'to_weight', 'to_qty', 'narration', 'created_by',
    ];
    protected $casts = ['date' => 'date'];

    public function fromItem() { return $this->belongsTo(Item::class, 'from_item_id'); }
    public function toItem() { return $this->belongsTo(Item::class, 'to_item_id'); }
}
