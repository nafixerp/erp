<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'date', 'order_no', 'client_id', 'expected_date',
        'subtotal', 'discount_amount', 'tax_amount', 'total_amount',
        'narration', 'status', 'created_by',
    ];

    protected $casts = ['date' => 'date', 'expected_date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function items(): HasMany { return $this->hasMany(PurchaseOrderItem::class); }
}
