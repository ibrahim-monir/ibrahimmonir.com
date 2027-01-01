<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OutreachMessage extends Model
{
    protected $fillable = [
        'lead_id', 'campaign_id', 'template_id', 'subject', 'body_snapshot',
        'status', 'sent_at', 'opened_at', 'clicked_at', 'provider_message_id',
        'error', 'token',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'opened_at' => 'datetime',
        'clicked_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $message) {
            if (empty($message->token)) {
                $message->token = Str::random(48);
            }
        });
    }

    public function lead() { return $this->belongsTo(OutreachLead::class, 'lead_id'); }

    public function campaign() { return $this->belongsTo(OutreachCampaign::class, 'campaign_id'); }

    public function template() { return $this->belongsTo(OutreachTemplate::class, 'template_id'); }

    public function events() { return $this->hasMany(OutreachEvent::class, 'message_id'); }

    public function opens() { return $this->hasMany(OutreachEvent::class, 'message_id')->where('type', 'open'); }

    public function clicks() { return $this->hasMany(OutreachEvent::class, 'message_id')->where('type', 'click'); }

    public static function sentTodayCount(): int
    {
        return static::where('status', 'sent')->whereDate('sent_at', today())->count();
    }

    /** Effective daily cap; a misconfigured 0/empty value falls back to 10. */
    public static function dailyCap(): int
    {
        $cap = (int) config('outreach.daily_cap', 10);

        return $cap > 0 ? $cap : 10;
    }

    public static function remainingToday(): int
    {
        return max(0, static::dailyCap() - static::sentTodayCount());
    }
}
