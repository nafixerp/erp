<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountGroupBs extends Model
{
    protected $table = 'account_groups_bs';
    protected $fillable = ['name', 'type', 'sort_order'];

    public function accountGroups(): HasMany
    {
        return $this->hasMany(AccountGroup::class, 'bs_group_id');
    }
}
