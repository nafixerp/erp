<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'name', 'designation', 'department', 'phone', 'email', 'address',
        'join_date', 'leave_date', 'salary', 'bank_account', 'bank_ifsc',
        'pan', 'aadhar', 'active', 'user_id',
    ];

    protected $casts = ['join_date' => 'date', 'leave_date' => 'date', 'active' => 'boolean'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function leaves(): HasMany { return $this->hasMany(StaffLeave::class); }
    public function logs(): HasMany { return $this->hasMany(StaffLog::class); }
}
