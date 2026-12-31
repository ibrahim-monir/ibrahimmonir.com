<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachCampaign extends Model
{
    protected $fillable = [
        'name', 'template_id', 'filters', 'daily_limit', 'scheduled_at', 'status', 'stats',
    ];

    protected $casts = [
        'filters' => 'array',
        'stats' => 'array',
        'daily_limit' => 'integer',
        'scheduled_at' => 'datetime',
    ];

    public function template() { return $this->belongsTo(OutreachTemplate::class, 'template_id'); }

    public function messages() { return $this->hasMany(OutreachMessage::class, 'campaign_id'); }
}
