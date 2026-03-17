<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftTable extends Model
{
    protected $table = 'gift_table';
    protected $fillable = ['points', 'particulars'];
}
