<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salesman extends Model
{
    protected $table = 'salesmen';
    protected $fillable = ['name', 'phone', 'commission_pct', 'active'];
    protected $casts = ['active' => 'boolean'];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
