<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignRecipient extends Model
{
    protected $fillable = ['campaign_id', 'client_id', 'status', 'sent_at'];

    public function campaign() { return $this->belongsTo(Campaign::class); }
    public function client() { return $this->belongsTo(Client::class); }
}
