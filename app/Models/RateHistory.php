<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateHistory extends Model
{
    protected $table = 'rate_history';

    protected $fillable = ['rate_type', 'rate', 'date', 'time', 'created_by'];

    protected $casts = [
        'rate' => 'decimal:4',
        'date' => 'date',
    ];
}
