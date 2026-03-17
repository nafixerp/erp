<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MCTable extends Model
{
    protected $table = 'mc_table';
    protected $fillable = ['item_code', 'purity_code', 'weight_from', 'weight_to', 'mc', 'mc_per_gm', 'mc_per_qty', 'va_perc'];

    public static function findForWeight(string $itemCode, float $weight, ?string $purityCode = null): ?self
    {
        return static::where('item_code', $itemCode)
            ->when($purityCode, fn($q) => $q->where('purity_code', $purityCode))
            ->where('weight_from', '<=', $weight)
            ->where('weight_to', '>=', $weight)
            ->first();
    }
}
