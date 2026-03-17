<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurityType extends Model
{
    protected $table = 'purity_types';

    protected $fillable = ['code', 'name', 'touch'];

    protected $casts = [
        'touch' => 'decimal:4',
    ];
}
