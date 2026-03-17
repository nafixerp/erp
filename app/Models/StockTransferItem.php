<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransferItem extends Model
{
    protected $table = 'transfer_items';

    protected $fillable = [
        'transfer_id', 'item_id', 'color_id', 'size_id', 'quantity', 'rate',
    ];

    public function transfer(): BelongsTo { return $this->belongsTo(StockTransfer::class, 'transfer_id'); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
    public function color(): BelongsTo { return $this->belongsTo(Color::class); }
    public function size(): BelongsTo { return $this->belongsTo(Size::class); }
}
