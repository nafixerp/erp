<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WastageTable extends Model
{
    protected $table = 'wastage_table';
    protected $fillable = ['item_code', 'purity_code', 'weight_from', 'weight_to', 'wastage', 'is_percentage'];
    protected $casts = ['is_percentage' => 'boolean'];

    public static function findForWeight(string $itemCode, float $weight, ?string $purityCode = null): ?self
    {
        return static::where('item_code', $itemCode)
            ->when($purityCode, fn($q) => $q->where('purity_code', $purityCode))
            ->where('weight_from', '<=', $weight)
            ->where('weight_to', '>=', $weight)
            ->first();
    }
}
