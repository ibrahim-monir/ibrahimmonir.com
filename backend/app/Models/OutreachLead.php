<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OutreachLead extends Model
{
    public const STATUSES = [
        'new', 'contacted', 'replied', 'meeting', 'proposal_sent',
        'won', 'lost', 'unsubscribed', 'bounced',
    ];

    public const PRIORITIES = ['high', 'medium', 'low'];

    public const WEBSITE_STATUSES = ['none', 'outdated', 'slow', 'no_ecommerce', 'ok'];

    protected $fillable = [
        'business_name', 'niche', 'country', 'city', 'website', 'website_status',
        'email', 'email_source_url', 'phone_whatsapp', 'social_url',
        'relevance_note', 'suggested_service', 'priority', 'status', 'score',
        'last_contacted_at', 'next_followup_at', 'notes', 'token',
    ];

    protected $casts = [
        'score' => 'integer',
        'last_contacted_at' => 'datetime',
        'next_followup_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $lead) {
            if (empty($lead->token)) {
                $lead->token = Str::random(48);
            }
            $lead->email = Str::lower(trim((string) $lead->email));
        });
    }

    public function messages() { return $this->hasMany(OutreachMessage::class, 'lead_id'); }

    public function events() { return $this->hasMany(OutreachEvent::class, 'lead_id'); }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeContactable(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['unsubscribed', 'bounced', 'won', 'lost'])
            ->whereNotIn('email', OutreachSuppression::query()->select('email'));
    }

    public function scopeFollowupDue(Builder $query): Builder
    {
        return $query->where('status', 'contacted')
            ->whereNotNull('next_followup_at')
            ->where('next_followup_at', '<=', now());
    }

    public function isSuppressed(): bool
    {
        return OutreachSuppression::where('email', $this->email)->exists();
    }

    public function currency(): string
    {
        return in_array(Str::lower(trim((string) $this->country)), ['bangladesh', 'bd'], true)
            ? 'BDT' : 'USD';
    }

    public function priceFrom(): int
    {
        return (int) config('outreach.price_from.' . $this->currency(), 0);
    }

    public function priceFromFormatted(): string
    {
        return $this->currency() === 'BDT'
            ? '৳' . number_format($this->priceFrom())
            : '$' . number_format($this->priceFrom());
    }

    public function proposalUrl(): string
    {
        return config('outreach.proposal_base_url') . '?t=' . $this->token;
    }
}
