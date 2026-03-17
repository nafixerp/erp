<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointCardRule extends Model
{
    protected $fillable = ['code', 'item_subgroup', 'point_based_on', 'value_for_1_point', 'value_per_point'];
}
