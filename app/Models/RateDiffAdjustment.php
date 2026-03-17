<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateDiffAdjustment extends Model
{
    protected $fillable = ['date', 'doc_no', 'client_id', 'bill_no', 'old_rate', 'new_rate', 'quantity', 'difference_amount', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }
}
