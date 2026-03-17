<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherItem extends Model
{
    protected $fillable = ['code', 'name', 'group', 'sale_rate', 'purchase_rate', 'cost', 'opening_cost', 'opening_stock', 'stock', 'keep_stock'];
    protected $casts = ['keep_stock' => 'boolean'];

    public function transactions() { return $this->hasMany(OtherItemTransaction::class); }
}
