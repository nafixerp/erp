<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name', 'description', 'client_id', 'start_date', 'end_date',
        'budget', 'cost', 'status', 'manager_id',
    ];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function manager(): BelongsTo { return $this->belongsTo(Staff::class, 'manager_id'); }
    public function tasks(): HasMany { return $this->hasMany(Task::class); }
}
