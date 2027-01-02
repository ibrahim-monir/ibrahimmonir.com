<?php

namespace App\Filament\Pages;

use App\Models\OutreachEvent;
use App\Models\OutreachLead;
use App\Models\OutreachMessage;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OutreachDashboardPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Outreach Dashboard';
    protected static string|\UnitEnum|null $navigationGroup = 'Outreach';
    protected static ?int $navigationSort = 0;
    protected static ?string $slug = 'outreach-dashboard';

    protected string $view = 'filament.pages.outreach-dashboard-page';

    public array $stats = [];

    public function mount(): void
    {
        $this->refreshStats();
    }

    public function refreshStats(): void
    {
        $tz = 'Asia/Dhaka';
        $today = Carbon::now($tz)->startOfDay();

        $totalLeads = OutreachLead::count();
        $contacted = OutreachLead::whereNotNull('last_contacted_at')->count();
        $sentTotal = OutreachMessage::where('status', 'sent')->count();
        $sentToday = OutreachMessage::sentTodayCount();
        $cap = OutreachMessage::dailyCap();
        $opens = OutreachEvent::where('type', 'open')->count();
        $uniqueOpens = OutreachEvent::where('type', 'open')->distinct('lead_id')->count('lead_id');
        $clicks = OutreachEvent::where('type', 'click')->count();
        $uniqueClicks = OutreachEvent::where('type', 'click')->distinct('lead_id')->count('lead_id');
        $replies = OutreachLead::whereIn('status', ['replied', 'meeting', 'proposal_sent', 'won'])->count();
        $unsubscribed = OutreachLead::where('status', 'unsubscribed')->count()
            + OutreachEvent::where('type', 'unsubscribe')->count();
        $failed = OutreachMessage::where('status', 'failed')->count();
        $queued = OutreachMessage::where('status', 'queued')->count();

        // Funnel
        $funnel = [
            ['label' => 'Total Leads', 'value' => $totalLeads],
            ['label' => 'Contacted', 'value' => $contacted],
            ['label' => 'Opened', 'value' => $uniqueOpens],
            ['label' => 'Clicked', 'value' => $uniqueClicks],
            ['label' => 'Replied+', 'value' => $replies],
            ['label' => 'Won', 'value' => OutreachLead::where('status', 'won')->count()],
        ];

        // Last 14 days sent/open/click
        $days = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $days[] = [
                'date' => $d->format('d M'),
                'sent' => OutreachMessage::where('status', 'sent')->whereDate('sent_at', $d->toDateString())->count(),
                'opens' => OutreachEvent::where('type', 'open')->whereDate('created_at', $d->toDateString())->count(),
                'clicks' => OutreachEvent::where('type', 'click')->whereDate('created_at', $d->toDateString())->count(),
            ];
        }

        $byNiche = OutreachLead::select('niche', DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN last_contacted_at IS NOT NULL THEN 1 ELSE 0 END) as contacted'))
            ->groupBy('niche')->orderByDesc('total')->limit(15)->get()
            ->map(fn ($r) => ['key' => $r->niche, 'name' => $r->niche ?: '—', 'total' => (int) $r->total, 'contacted' => (int) $r->contacted])->all();

        $byCity = OutreachLead::select('city', 'country', DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN last_contacted_at IS NOT NULL THEN 1 ELSE 0 END) as contacted'))
            ->groupBy('city', 'country')->orderByDesc('total')->limit(15)->get()
            ->map(fn ($r) => ['key' => $r->city, 'name' => trim(($r->city ?: '—') . ', ' . ($r->country ?: '')), 'total' => (int) $r->total, 'contacted' => (int) $r->contacted])->all();

        $byStatus = OutreachLead::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')->orderByDesc('total')->get()
            ->map(fn ($r) => ['key' => $r->status, 'name' => $r->status, 'total' => (int) $r->total])->all();

        $recent = OutreachMessage::with('lead')->latest('id')->limit(10)->get()
            ->map(fn ($m) => [
                'lead_id' => $m->lead_id, 'business' => $m->lead?->business_name ?? '—',
                'email' => $m->lead?->email ?? '—',
                'subject' => $m->subject,
                'status' => $m->status,
                'when' => optional($m->sent_at ?? $m->created_at)->timezone($tz)->format('d M, h:i A'),
                'error' => $m->error ?? null,
            ])->all();

        $topEngaged = OutreachLead::select('outreach_leads.*',
                DB::raw('(SELECT COUNT(*) FROM outreach_events WHERE outreach_events.lead_id = outreach_leads.id AND type = \'open\') as opens_count'),
                DB::raw('(SELECT COUNT(*) FROM outreach_events WHERE outreach_events.lead_id = outreach_leads.id AND type = \'click\') as clicks_count'))
            ->havingRaw('opens_count + clicks_count > 0')
            ->orderByRaw('clicks_count DESC, opens_count DESC')->limit(10)->get()
            ->map(fn ($l) => [
                'lead_id' => $l->id, 'business' => $l->business_name, 'city' => $l->city, 'niche' => $l->niche,
                'opens' => (int) $l->opens_count, 'clicks' => (int) $l->clicks_count, 'status' => $l->status,
            ])->all();

        $this->stats = compact('totalLeads', 'contacted', 'sentTotal', 'sentToday', 'cap', 'opens',
            'uniqueOpens', 'clicks', 'uniqueClicks', 'replies', 'unsubscribed', 'failed', 'queued',
            'funnel', 'days', 'byNiche', 'byCity', 'byStatus', 'recent', 'topEngaged');
        $this->stats['openRate'] = $sentTotal ? round($uniqueOpens / $sentTotal * 100, 1) : 0;
        $this->stats['clickRate'] = $sentTotal ? round($uniqueClicks / $sentTotal * 100, 1) : 0;
        $this->stats['updatedAt'] = Carbon::now($tz)->format('h:i:s A');
    }
}
