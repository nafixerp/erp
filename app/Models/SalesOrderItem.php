<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrderItem extends Model
{
    protected $fillable = [
        'sales_order_id', 'item_id', 'color_id', 'size_id', 'unit_id',
        'quantity', 'dispatched_qty', 'rate', 'amount', 'discount_pct', 'status',
    ];

    public function salesOrder(): BelongsTo { return $this->belongsTo(SalesOrder::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
