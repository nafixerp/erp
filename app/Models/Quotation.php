<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    protected $fillable = [
        'date', 'quotation_no', 'client_id', 'salesman_id', 'valid_until',
        'subject', 'header_notes', 'footer_notes', 'terms',
        'subtotal', 'discount_amount', 'tax_amount', 'total_amount',
        'status', 'converted_to_order_id', 'created_by',
    ];

    protected $casts = ['date' => 'date', 'valid_until' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function salesman(): BelongsTo { return $this->belongsTo(Salesman::class); }
    public function items(): HasMany { return $this->hasMany(QuotationItem::class); }
}
