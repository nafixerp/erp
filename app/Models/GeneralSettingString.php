<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSettingString extends Model
{
    protected $table = 'generals';

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value', 'description'];
}
