<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxRate extends Model
{
    protected $fillable = ['tax_group_id', 'effective_from', 'sgst_rate', 'cgst_rate', 'igst_rate'];
    protected $casts = ['effective_from' => 'date'];

    public function taxGroup(): BelongsTo
    {
        return $this->belongsTo(TaxGroup::class);
    }
}
