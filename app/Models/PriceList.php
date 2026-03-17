<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PriceList extends Model
{
    protected $fillable = ['name', 'effective_from', 'effective_to', 'markup_pct', 'active'];

    protected $casts = ['effective_from' => 'date', 'effective_to' => 'date', 'active' => 'boolean'];

    public function items(): HasMany { return $this->hasMany(PriceListItem::class); }
}
