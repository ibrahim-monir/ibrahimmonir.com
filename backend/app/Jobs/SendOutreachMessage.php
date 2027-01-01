<?php

namespace App\Jobs;

use App\Mail\OutreachMail;
use App\Models\OutreachEvent;
use App\Models\OutreachLead;
use App\Models\OutreachMessage;
use App\Models\OutreachSuppression;
use App\Models\OutreachTemplate;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Sends one outreach email. Suppression list and the daily cap are checked
 * here (not only in the UI) so no path can bypass them.
 */
class SendOutreachMessage implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $leadId,
        public int $templateId,
        public ?int $campaignId = null,
        public ?int $messageId = null,
    ) {}

    public function handle(): void
    {
        $lead = OutreachLead::find($this->leadId);
        $template = OutreachTemplate::find($this->templateId);

        if (! $lead || ! $template) {
            Log::warning('SendOutreachMessage: lead/template missing', [
                'lead_id' => $this->leadId, 'template_id' => $this->templateId,
            ]);
            return;
        }

        $message = $this->messageId ? OutreachMessage::find($this->messageId) : null;
        $message ??= OutreachMessage::create([
            'lead_id' => $lead->id,
            'campaign_id' => $this->campaignId,
            'template_id' => $template->id,
            'subject' => $template->subject,
            'status' => 'queued',
        ]);

        if (OutreachSuppression::isSuppressed($lead->email)
            || in_array($lead->status, ['unsubscribed', 'bounced'], true)) {
            $message->update(['status' => 'failed', 'error' => 'suppressed']);
            return;
        }

        if (OutreachMessage::remainingToday() <= 0) {
            $message->update(['status' => 'failed', 'error' => 'daily_cap_reached']);
            Log::info('SendOutreachMessage: daily cap reached, skipped', ['lead_id' => $lead->id]);
            return;
        }

        $clickUrl = config('outreach.tracking_base_url') . '/outreach/c/' . $message->token;
        $rendered = $template->renderFor($lead, $clickUrl);
        $message->update([
            'subject' => $rendered['subject'],
            'body_snapshot' => $rendered['body'],
        ]);

        try {
            Mail::to($lead->email)->send(new OutreachMail($message->fresh(['lead'])));
        } catch (\Throwable $e) {
            $message->update(['status' => 'failed', 'error' => $e->getMessage()]);
            throw $e;
        }

        $message->update(['status' => 'sent', 'sent_at' => now()]);

        $lead->update([
            'status' => in_array($lead->status, ['replied', 'meeting', 'proposal_sent', 'won'], true)
                ? $lead->status : 'contacted',
            'last_contacted_at' => now(),
            'next_followup_at' => now()->addDays(3),
        ]);

        OutreachEvent::create([
            'message_id' => $message->id,
            'lead_id' => $lead->id,
            'type' => 'sent',
        ]);
    }
}
