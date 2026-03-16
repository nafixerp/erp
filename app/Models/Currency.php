<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = ['code', 'name', 'symbol', 'exchange_rate', 'is_base', 'active'];

    protected $casts = ['is_base' => 'boolean', 'active' => 'boolean'];
}
