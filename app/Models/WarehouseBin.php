<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseBin extends Model
{
    protected $fillable = ['place_id', 'zone', 'rack', 'shelf', 'bin', 'full_code', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function place(): BelongsTo { return $this->belongsTo(Place::class); }
}
