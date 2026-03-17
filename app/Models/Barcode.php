<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barcode extends Model
{
    protected $fillable = [
        'barcode_no', 'item_code', 'item_name', 'purity_code', 'stock_type',
        'counter_code', 'gross_weight', 'stone_weight', 'stone_amount', 'net_weight',
        'mc', 'wastage', 'touch', 'va_perc', 'rate', 'amount',
        'color_id', 'size_id', 'status', 'sold_in_bill', 'sold_date', 'created_by',
    ];
    protected $casts = ['sold_date' => 'date'];

    public function color() { return $this->belongsTo(Color::class); }
    public function size() { return $this->belongsTo(Size::class); }

    public function scopeAvailable($q) { return $q->where('status', 'available'); }
    public function scopeSold($q) { return $q->where('status', 'sold'); }
}
