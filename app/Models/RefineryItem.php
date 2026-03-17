<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefineryItem extends Model
{
    protected $fillable = ['refinery_id', 'item_type', 'weight', 'touch', 'pure_weight'];

    public function refinery() { return $this->belongsTo(RefineryEntry::class, 'refinery_id'); }
}
