<?php

namespace App\Filament\Widgets;

use App\Models\OutreachEvent;
use App\Models\OutreachLead;
use App\Models\OutreachMessage;
use App\Models\OutreachSuppression;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OutreachStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 10;

    protected function getStats(): array
    {
        $byStatus = OutreachLead::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byCountry = OutreachLead::query()
            ->whereNotNull('country')
            ->selectRaw('country, count(*) as total')
            ->groupBy('country')
            ->orderByDesc('total')
            ->limit(3)
            ->get()
            ->map(fn ($row) => "{$row->country} {$row->total}")
            ->implode(' · ');

        $sentToday = OutreachMessage::sentTodayCount();
        $cap = (int) config('outreach.daily_cap', 20);
        $replies = ($byStatus['replied'] ?? 0) + ($byStatus['meeting'] ?? 0)
            + ($byStatus['proposal_sent'] ?? 0) + ($byStatus['won'] ?? 0);

        return [
            Stat::make('Outreach Leads', OutreachLead::count())
                ->description($byCountry ?: 'No leads yet — import a CSV')
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary'),

            Stat::make('Funnel', ($byStatus['new'] ?? 0) . ' new')
                ->description(($byStatus['contacted'] ?? 0) . ' contacted · '
                    . $replies . ' replied+ · ' . ($byStatus['won'] ?? 0) . ' won')
                ->icon(Heroicon::OutlinedArrowTrendingUp)
                ->color('info'),

            Stat::make('Sent Today', "{$sentToday} / {$cap}")
                ->description(OutreachMessage::remainingToday() . ' remaining under daily cap')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($sentToday >= $cap ? 'warning' : 'success'),

            Stat::make('Opens / Clicks',
                    OutreachEvent::where('type', 'open')->count() . ' / '
                    . OutreachEvent::where('type', 'click')->count())
                ->description(OutreachSuppression::count() . ' suppressed addresses')
                ->icon(Heroicon::OutlinedInbox)
                ->color('gray'),
        ];
    }
}
