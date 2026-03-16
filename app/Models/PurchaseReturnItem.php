<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseReturnItem extends Model
{
    protected $fillable = [
        'purchase_return_id', 'item_id', 'color_id', 'size_id', 'place_id', 'unit_id',
        'quantity', 'rate', 'amount', 'discount_pct', 'discount_amount',
        'taxable_amount', 'sgst_pct', 'sgst_amount', 'cgst_pct', 'cgst_amount',
        'igst_pct', 'igst_amount', 'total',
    ];

    public function purchaseReturn(): BelongsTo { return $this->belongsTo(PurchaseReturn::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
