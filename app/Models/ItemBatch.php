<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemBatch extends Model
{
    protected $fillable = [
        'item_id', 'batch_no', 'serial_no', 'manufacture_date', 'expiry_date',
        'quantity', 'cost_price', 'place_id',
    ];

    protected $casts = ['manufacture_date' => 'date', 'expiry_date' => 'date'];

    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
    public function place(): BelongsTo { return $this->belongsTo(Place::class); }
}
