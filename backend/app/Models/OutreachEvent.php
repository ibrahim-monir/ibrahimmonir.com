<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachEvent extends Model
{
    protected $fillable = ['message_id', 'lead_id', 'type', 'url', 'ip', 'user_agent'];

    public function message() { return $this->belongsTo(OutreachMessage::class, 'message_id'); }

    public function lead() { return $this->belongsTo(OutreachLead::class, 'lead_id'); }
}
