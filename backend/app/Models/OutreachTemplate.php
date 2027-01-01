<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachTemplate extends Model
{
    public const VARIABLES = [
        '{business_name}', '{niche}', '{website_issue}',
        '{service}', '{price_from}', '{proposal_url}',
    ];

    protected $fillable = ['name', 'language', 'segment', 'subject', 'body', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function campaigns() { return $this->hasMany(OutreachCampaign::class, 'template_id'); }

    public function messages() { return $this->hasMany(OutreachMessage::class, 'template_id'); }

    /**
     * Replace template variables for a lead. $proposalUrl is the (click-wrapped)
     * link to embed; defaults to the lead's direct proposal URL.
     *
     * @return array{subject: string, body: string}
     */
    public function renderFor(OutreachLead $lead, ?string $proposalUrl = null): array
    {
        $vars = [
            '{business_name}' => (string) ($lead->business_name ?: ''),
            '{niche}' => $lead->niche ?: ($this->language === 'bn' ? 'আপনাদের ব্যবসা' : 'your business'),
            '{website_issue}' => $this->websiteIssue($lead),
            '{service}' => $lead->suggested_service ?: ($this->segment ?: 'website'),
            '{price_from}' => $lead->priceFromFormatted(),
            '{proposal_url}' => $proposalUrl ?: $lead->proposalUrl(),
        ];

        return [
            'subject' => strtr((string) $this->subject, $vars),
            'body' => strtr((string) $this->body, $vars),
        ];
    }

    private function websiteIssue(OutreachLead $lead): string
    {
        $bn = $this->language === 'bn';

        return match ($lead->website_status) {
            'none' => $bn ? 'এখনো কোনো ওয়েবসাইট নেই' : 'you do not have a website yet',
            'outdated' => $bn ? 'ওয়েবসাইটটি বেশ পুরনো ডিজাইনের' : 'your website design looks outdated',
            'slow' => $bn ? 'ওয়েবসাইটটি লোড হতে অনেক সময় নেয়' : 'your website loads very slowly',
            'no_ecommerce' => $bn ? 'অনলাইনে অর্ডার নেওয়ার ব্যবস্থা নেই' : 'customers cannot order online yet',
            default => $bn ? 'ওয়েবসাইটে আরও উন্নতির সুযোগ আছে' : 'your website could convert much better',
        };
    }
}
