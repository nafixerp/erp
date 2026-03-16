<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceListItem extends Model
{
    protected $fillable = ['price_list_id', 'item_id', 'rate', 'min_qty'];

    public function priceList(): BelongsTo { return $this->belongsTo(PriceList::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
