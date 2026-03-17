<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id', 'item_id', 'color_id', 'size_id', 'unit_id',
        'quantity', 'rate', 'amount', 'discount_pct', 'discount_amount',
        'taxable_amount', 'tax_amount', 'total',
    ];

    public function quotation(): BelongsTo { return $this->belongsTo(Quotation::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
