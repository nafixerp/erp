<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrder extends Model
{
    protected $fillable = [
        'date', 'order_no', 'client_id', 'salesman_id', 'delivery_date',
        'subtotal', 'discount_amount', 'tax_amount', 'total_amount',
        'narration', 'status', 'created_by',
    ];

    protected $casts = ['date' => 'date', 'delivery_date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function salesman(): BelongsTo { return $this->belongsTo(Salesman::class); }
    public function items(): HasMany { return $this->hasMany(SalesOrderItem::class); }
}
