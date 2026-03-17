<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemRate extends Model
{
    protected $fillable = ['item_id', 'rate_type_id', 'color_id', 'size_id', 'rate'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function rateType(): BelongsTo
    {
        return $this->belongsTo(RateType::class);
    }
}
