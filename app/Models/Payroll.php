<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $table = 'payroll';

    protected $fillable = [
        'payroll_no', 'month', 'year', 'staff_id', 'basic_salary', 'total_earnings',
        'total_deductions', 'net_salary', 'working_days', 'present_days', 'leave_days',
        'payment_mode', 'status', 'paid_date', 'created_by',
    ];

    protected $casts = ['paid_date' => 'date'];

    public function staff(): BelongsTo { return $this->belongsTo(Staff::class); }
    public function details(): HasMany { return $this->hasMany(PayrollDetail::class); }
}
