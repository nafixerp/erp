<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryChallan extends Model
{
    protected $fillable = [
        'date', 'challan_no', 'client_id', 'place_id', 'vehicle_no',
        'transport', 'narration', 'status', 'sale_id', 'created_by',
    ];

    protected $casts = ['date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function place(): BelongsTo { return $this->belongsTo(Place::class); }
    public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
    public function items(): HasMany { return $this->hasMany(DeliveryChallanItem::class); }
}
