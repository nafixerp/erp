<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPoint extends Model
{
    protected $fillable = ['client_id', 'date', 'ref_type', 'ref_id', 'points_earned', 'points_redeemed', 'balance'];
    protected $casts = ['date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }
}
