<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    protected $fillable = ['code', 'name', 'start_bill_no', 'current_no'];
}
