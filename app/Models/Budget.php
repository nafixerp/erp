<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Budget extends Model
{
    protected $fillable = ['name', 'financial_year_id', 'start_date', 'end_date', 'status'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function financialYear(): BelongsTo { return $this->belongsTo(FinancialYear::class); }
    public function items(): HasMany { return $this->hasMany(BudgetItem::class); }
}
