<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockType extends Model
{
    protected $table = 'stock_types';

    protected $fillable = ['code', 'name', 'is_default', 'compare'];

    protected $casts = [
        'is_default' => 'boolean',
        'compare' => 'boolean',
    ];
}
