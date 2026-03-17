<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemGroup extends Model
{
    protected $table = 'item_groups';

    protected $fillable = ['code', 'name', 'regional_name', 'item_type', 'position', 'show_in_stock_report'];

    protected $casts = ['show_in_stock_report' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'group_id');
    }

    public function subGroups(): HasMany
    {
        return $this->hasMany(ItemSubGroup::class, 'group_id');
    }
}
