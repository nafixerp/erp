<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    protected $fillable = [
        'date', 'doc_no', 'slip_no', 'client_id', 'complaint',
        'expected_date', 'status', 'total_amount', 'paid_amount', 'created_by',
    ];
    protected $casts = ['date' => 'date', 'expected_date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }
    public function items() { return $this->hasMany(RepairItem::class); }
}
