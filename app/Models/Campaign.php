<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = ['name', 'description', 'type', 'message', 'scheduled_date', 'status', 'sent_count', 'created_by'];
    protected $casts = ['scheduled_date' => 'date'];

    public function recipients() { return $this->hasMany(CampaignRecipient::class); }
}
