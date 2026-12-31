<?php

namespace App\Filament\Widgets;

use App\Models\AmanatDownload;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AmanatDownloadsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 11;

    protected function getStats(): array
    {
        $total = AmanatDownload::totalCount();
        $today = AmanatDownload::todayCount();

        $recent = AmanatDownload::query()
            ->orderByDesc('download_date')
            ->limit(7)
            ->get()
            ->map(fn ($row) => $row->download_date->format('d M') . ': ' . $row->count)
            ->implode(' · ');

        return [
            Stat::make('আমানত APK Downloads', number_format($total))
                ->description("আজ {$today} · মোট {$total}")
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('success'),

            Stat::make('আজকের ডাউনলোড', number_format($today))
                ->description($recent ?: 'এখনো কোনো ডাউনলোড হয়নি')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->color('primary'),
        ];
    }
}
