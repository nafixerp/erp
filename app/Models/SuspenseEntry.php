<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuspenseEntry extends Model
{
    protected $fillable = ['date', 'doc_no', 'account_id', 'debit', 'credit', 'narration', 'status', 'created_by'];
    protected $casts = ['date' => 'date'];

    public function account() { return $this->belongsTo(Account::class); }
}
