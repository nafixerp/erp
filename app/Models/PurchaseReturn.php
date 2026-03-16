<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseReturn extends Model
{
    protected $fillable = [
        'date', 'return_no', 'purchase_id', 'original_invoice', 'client_id',
        'bill_type_id', 'place_id', 'subtotal', 'discount_amount', 'taxable_amount',
        'sgst_amount', 'cgst_amount', 'igst_amount', 'round_off',
        'total_amount', 'net_amount', 'narration', 'status', 'created_by',
    ];

    protected $casts = ['date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function purchase(): BelongsTo { return $this->belongsTo(Purchase::class); }
    public function items(): HasMany { return $this->hasMany(PurchaseReturnItem::class); }
}
