<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'company';

    protected $fillable = [
        'name', 'address1', 'address2', 'address3', 'city', 'state', 'pincode',
        'phone', 'mobile', 'email', 'website', 'gstin', 'pan', 'cin',
        'bankname', 'bankacno', 'bankifsc', 'bankbranch', 'taxtype', 'statecode',
        'logo', 'tcsperc',
    ];
}
