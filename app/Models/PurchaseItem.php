<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $fillable = [
        'purchase_id', 'item_id', 'color_id', 'size_id', 'place_id', 'unit_id',
        'quantity', 'free_qty', 'rate', 'amount', 'discount_pct', 'discount_amount',
        'taxable_amount', 'sgst_pct', 'sgst_amount', 'cgst_pct', 'cgst_amount',
        'igst_pct', 'igst_amount', 'cess_pct', 'cess_amount', 'total', 'hsn_code',
    ];

    public function purchase(): BelongsTo { return $this->belongsTo(Purchase::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
