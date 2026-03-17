<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseCategory extends Model
{
    protected $fillable = ['name', 'account_id', 'active'];

    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
    public function expenses(): HasMany { return $this->hasMany(Expense::class, 'category_id'); }
}
