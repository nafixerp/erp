<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecurringInvoice extends Model
{
    protected $fillable = [
        'type', 'client_id', 'frequency', 'start_date', 'end_date', 'next_date',
        'amount', 'template_data', 'is_active', 'generated_count',
    ];

    protected $casts = [
        'start_date' => 'date', 'end_date' => 'date', 'next_date' => 'date',
        'template_data' => 'array', 'is_active' => 'boolean',
    ];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
}
