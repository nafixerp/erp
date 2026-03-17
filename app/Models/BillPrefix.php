<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillPrefix extends Model
{
    protected $fillable = [
        'code', 'name', 'tax_perc', 'form_no',
        's_prefix', 's_start_no', 'sr_prefix', 'sr_start_no',
        'p_prefix', 'p_start_no', 'pr_prefix', 'pr_start_no', 'active',
    ];
    protected $casts = ['active' => 'boolean'];
}
