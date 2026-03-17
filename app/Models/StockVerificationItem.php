<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockVerificationItem extends Model
{
    protected $fillable = [
        'verification_id', 'item_id', 'system_qty', 'physical_qty', 'difference',
        'system_weight', 'physical_weight', 'weight_difference', 'remarks',
    ];

    public function verification() { return $this->belongsTo(StockVerification::class, 'verification_id'); }
    public function item() { return $this->belongsTo(Item::class); }
}
