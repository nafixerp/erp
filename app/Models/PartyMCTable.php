<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartyMCTable extends Model
{
    protected $table = 'party_mc_table';
    protected $fillable = ['party_code', 'item_code', 'model', 'wastage', 'mc', 'mc_perc', 'mc_per_qty', 'touch', 'formula'];
}
