<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id', 'item_id', 'color_id', 'size_id', 'place_id', 'unit_id',
        'quantity', 'free_qty', 'rate', 'amount', 'discount_pct', 'discount_amount',
        'taxable_amount', 'sgst_pct', 'sgst_amount', 'cgst_pct', 'cgst_amount',
        'igst_pct', 'igst_amount', 'cess_pct', 'cess_amount', 'total', 'hsn_code',
    ];

    public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
    public function color(): BelongsTo { return $this->belongsTo(Color::class); }
    public function size(): BelongsTo { return $this->belongsTo(Size::class); }
    public function place(): BelongsTo { return $this->belongsTo(Place::class); }
    public function unit(): BelongsTo { return $this->belongsTo(Unit::class); }
}
