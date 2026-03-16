<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountSlab extends Model
{
    protected $fillable = ['name', 'from_amount', 'to_amount', 'discount_pct', 'active'];

    protected $casts = ['active' => 'boolean'];
}
