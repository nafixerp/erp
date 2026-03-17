<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSettingDecimal extends Model
{
    protected $table = 'generald';

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value', 'description'];
}
