<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockSuspense extends Model
{
    protected $table = 'stock_suspense';
    protected $fillable = ['date', 'doc_no', 'item_id', 'quantity', 'weight', 'description', 'status', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function item() { return $this->belongsTo(Item::class); }
}
