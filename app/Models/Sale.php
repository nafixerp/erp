<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'date', 'invoice_no', 'bill_type_id', 'client_id', 'salesman_id', 'place_id',
        'client_gstin', 'delivery_address', 'subtotal', 'discount_amount', 'discount_pct',
        'taxable_amount', 'sgst_amount', 'cgst_amount', 'igst_amount', 'cess_amount',
        'round_off', 'total_amount', 'tcs_amount', 'net_amount', 'received_amount',
        'balance_amount', 'payment_mode', 'narration', 'status',
        'eway_bill', 'vehicle_no', 'transport', 'po_no', 'po_date', 'created_by',
        'gold_rate', 'silver_rate', 'exchange_amount', 'exchange_weight',
        'hmc_amount', 'others_amount', 'bill_prefix_id',
    ];

    protected $casts = ['date' => 'date', 'po_date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function billType(): BelongsTo { return $this->belongsTo(BillType::class); }
    public function salesman(): BelongsTo { return $this->belongsTo(Salesman::class); }
    public function place(): BelongsTo { return $this->belongsTo(Place::class); }

    public function items(): HasMany { return $this->hasMany(SaleItem::class); }
    public function returns(): HasMany { return $this->hasMany(SalesReturn::class); }
}
