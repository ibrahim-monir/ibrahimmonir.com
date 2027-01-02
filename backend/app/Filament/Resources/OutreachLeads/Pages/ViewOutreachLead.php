<?php

namespace App\Filament\Resources\OutreachLeads\Pages;

use App\Filament\Resources\OutreachLeads\OutreachLeadResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewOutreachLead extends ViewRecord
{
    protected static string $resource = OutreachLeadResource::class;

    protected string $view = 'filament.resources.outreach-leads.view-outreach-lead';

    public function getTitle(): string
    {
        return $this->record->business_name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('proposal')
                ->label('Proposal page')
                ->icon(Heroicon::OutlinedDocumentText)
                ->url(fn () => $this->record->proposalUrl())
                ->openUrlInNewTab(),
            Action::make('whatsapp')
                ->label('WhatsApp')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color('success')
                ->visible(fn () => filled($this->record->phone_whatsapp))
                ->url(fn () => 'https://wa.me/' . preg_replace('/\D+/', '', (string) $this->record->phone_whatsapp))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }

    /** Messages + events for the timeline section of the view. */
    public function timeline(): array
    {
        $tz = 'Asia/Dhaka';

        $messages = $this->record->messages()
            ->withCount(['opens', 'clicks'])
            ->latest('id')->get()
            ->map(fn ($m) => [
                'subject' => $m->subject,
                'body' => $m->body_snapshot,
                'status' => $m->status,
                'when' => optional($m->sent_at ?? $m->created_at)->timezone($tz)->format('d M Y, h:i A'),
                'opens' => $m->opens_count,
                'clicks' => $m->clicks_count,
                'error' => $m->error,
            ])->all();

        $events = $this->record->events()->latest('id')->limit(50)->get()
            ->map(fn ($e) => [
                'type' => $e->type,
                'url' => $e->url,
                'when' => $e->created_at->timezone($tz)->format('d M Y, h:i A'),
            ])->all();

        return compact('messages', 'events');
    }
}
