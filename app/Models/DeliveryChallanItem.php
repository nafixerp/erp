<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryChallanItem extends Model
{
    protected $fillable = ['delivery_challan_id', 'item_id', 'color_id', 'size_id', 'quantity', 'rate'];

    public function deliveryChallan(): BelongsTo { return $this->belongsTo(DeliveryChallan::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
    public function color(): BelongsTo { return $this->belongsTo(Color::class); }
    public function size(): BelongsTo { return $this->belongsTo(Size::class); }
}
