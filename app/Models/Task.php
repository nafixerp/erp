<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'project_id', 'title', 'description', 'assigned_to',
        'priority', 'status', 'due_date', 'completed_date',
    ];

    protected $casts = ['due_date' => 'date', 'completed_date' => 'date'];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function assignee(): BelongsTo { return $this->belongsTo(Staff::class, 'assigned_to'); }
}
