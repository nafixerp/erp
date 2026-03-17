<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemSubGroup extends Model
{
    protected $table = 'item_sub_groups';

    protected $fillable = ['code', 'name'];
}
