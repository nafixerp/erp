<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffWeightTransaction extends Model
{
    protected $fillable = ['date', 'staff_id', 'type', 'weight', 'item_description', 'narration', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function staff() { return $this->belongsTo(Staff::class); }
}
