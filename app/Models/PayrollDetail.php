<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollDetail extends Model
{
    protected $fillable = ['payroll_id', 'component_id', 'type', 'amount'];

    public function payroll(): BelongsTo { return $this->belongsTo(Payroll::class); }
    public function component(): BelongsTo { return $this->belongsTo(PayrollComponent::class); }
}
