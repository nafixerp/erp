<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $fillable = [
        'date', 'invoice_no', 'vendor_invoice', 'vendor_invoice_date', 'bill_type_id',
        'client_id', 'place_id', 'subtotal', 'discount_amount', 'discount_pct',
        'taxable_amount', 'sgst_amount', 'cgst_amount', 'igst_amount', 'cess_amount',
        'round_off', 'total_amount', 'tcs_amount', 'net_amount', 'paid_amount',
        'balance_amount', 'payment_mode', 'narration', 'status', 'created_by',
        'gold_rate', 'silver_rate', 'others_amount', 'tcs_perc', 'bill_prefix_id',
    ];

    protected $casts = ['date' => 'date', 'vendor_invoice_date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function billType(): BelongsTo { return $this->belongsTo(BillType::class); }
    public function place(): BelongsTo { return $this->belongsTo(Place::class); }
    public function items(): HasMany { return $this->hasMany(PurchaseItem::class); }
    public function returns(): HasMany { return $this->hasMany(PurchaseReturn::class); }
}
