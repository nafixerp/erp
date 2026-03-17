<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaxGroup extends Model
{
    protected $fillable = [
        'name', 'type', 'sgst_rate', 'cgst_rate', 'igst_rate', 'vat_rate', 'cess_rate', 'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function taxRates(): HasMany
    {
        return $this->hasMany(TaxRate::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function getTotalGstRateAttribute(): float
    {
        return $this->sgst_rate + $this->cgst_rate;
    }
}
