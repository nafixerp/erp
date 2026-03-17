<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffLog extends Model
{
    protected $fillable = ['staff_id', 'date', 'time_in', 'time_out', 'status', 'notes'];
    protected $casts = ['date' => 'date'];

    public function staff(): BelongsTo { return $this->belongsTo(Staff::class); }
}
