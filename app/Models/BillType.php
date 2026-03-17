<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillType extends Model
{
    protected $fillable = ['name', 'prefix', 'type', 'active'];
    protected $casts = ['active' => 'boolean'];
}
