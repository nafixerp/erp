<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefineryEntry extends Model
{
    protected $fillable = [
        'date', 'doc_no', 'client_id', 'narration',
        'total_issued_weight', 'total_received_weight', 'loss_weight',
        'status', 'created_by',
    ];
    protected $casts = ['date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }
    public function items() { return $this->hasMany(RefineryItem::class, 'refinery_id'); }
}
