<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSettingInt extends Model
{
    protected $table = 'generali';

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value', 'description'];
}
