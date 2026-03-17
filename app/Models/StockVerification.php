<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockVerification extends Model
{
    protected $fillable = ['date', 'doc_no', 'place_id', 'status', 'remarks', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function place() { return $this->belongsTo(Place::class); }
    public function items() { return $this->hasMany(StockVerificationItem::class, 'verification_id'); }
}
