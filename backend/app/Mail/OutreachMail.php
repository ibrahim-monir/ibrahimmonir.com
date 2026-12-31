<?php

namespace App\Mail;

use App\Models\OutreachMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class OutreachMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $bodyText;

    public string $unsubscribeUrl;

    public string $pixelUrl;

    public function __construct(public OutreachMessage $message)
    {
        $base = config('outreach.tracking_base_url');
        $lead = $message->lead;

        $this->bodyText = (string) $message->body_snapshot;
        $this->unsubscribeUrl = $base . '/outreach/unsubscribe/' . $lead->token;
        $this->pixelUrl = $base . '/outreach/o/' . $message->token;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('outreach.from_address'), config('outreach.from_name')),
            replyTo: [new Address(config('outreach.reply_to'), config('outreach.from_name'))],
            subject: $this->message->subject,
        );
    }

    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => '<' . $this->unsubscribeUrl . '>',
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ]);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.outreach',
            text: 'emails.outreach-text',
            with: [
                'bodyText' => $this->bodyText,
                'unsubscribeUrl' => $this->unsubscribeUrl,
                'pixelUrl' => $this->pixelUrl,
                'businessName' => $this->message->lead->business_name,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
