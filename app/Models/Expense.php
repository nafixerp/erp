<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'date', 'expense_no', 'category_id', 'account_id', 'paid_to', 'amount',
        'tax_amount', 'total_amount', 'payment_mode', 'reference', 'description',
        'receipt_path', 'status', 'approved_by', 'created_by',
    ];

    protected $casts = ['date' => 'date'];

    public function category(): BelongsTo { return $this->belongsTo(ExpenseCategory::class); }
    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
}
