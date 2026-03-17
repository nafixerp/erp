<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReorderLevel extends Model
{
    protected $fillable = ['item_id', 'model', 'size', 'weight_from', 'weight_to', 'min_qty', 'max_qty'];

    public function item() { return $this->belongsTo(Item::class); }
}
