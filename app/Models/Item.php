<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'code', 'name', 'alias', 'description', 'category_id', 'unit_id', 'section_id',
        'tax_group_id', 'hsn_code', 'mrp', 'retail_rate', 'wholesale_rate', 'special_rate',
        'purchase_rate', 'min_stock', 'max_stock', 'reorder_level',
        'track_color', 'track_size', 'active', 'discount_pct',
        'opening_stock', 'opening_value',
    ];

    protected $casts = ['active' => 'boolean', 'track_color' => 'boolean', 'track_size' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function taxGroup(): BelongsTo
    {
        return $this->belongsTo(TaxGroup::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(ItemStock::class);
    }

    public function rates(): HasMany
    {
        return $this->hasMany(ItemRate::class);
    }

    public function getTotalStockAttribute(): float
    {
        return $this->stocks()->sum('quantity');
    }

    public function getStockAtPlace($placeId, $colorId = null, $sizeId = null): float
    {
        return $this->stocks()
            ->where('place_id', $placeId)
            ->when($colorId, fn($q) => $q->where('color_id', $colorId))
            ->when($sizeId, fn($q) => $q->where('size_id', $sizeId))
            ->sum('quantity');
    }
}
