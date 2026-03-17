<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransfer extends Model
{
    protected $table = 'transfers';

    protected $fillable = [
        'date', 'transfer_no', 'from_place_id', 'to_place_id',
        'narration', 'status', 'created_by',
    ];

    protected $casts = ['date' => 'date'];

    public function fromPlace(): BelongsTo { return $this->belongsTo(Place::class, 'from_place_id'); }
    public function toPlace(): BelongsTo { return $this->belongsTo(Place::class, 'to_place_id'); }
    public function items(): HasMany { return $this->hasMany(StockTransferItem::class, 'transfer_id'); }
}
