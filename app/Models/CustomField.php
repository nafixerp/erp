<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
    protected $fillable = [
        'module', 'field_name', 'field_label', 'field_type',
        'options', 'is_required', 'sort_order', 'active',
    ];

    protected $casts = ['is_required' => 'boolean', 'active' => 'boolean'];
}
