<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\ProductStat;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Products section on the main dashboard — full data on /admin/products-dashboard. */
class ProductsStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 12;

    protected function getStats(): array
    {
        $today = ProductStat::todayDhaka();

        $active = Product::where('is_active', true)->count();
        $visitsToday = (int) ProductStat::where('stat_date', $today)->sum('visits');
        $visitsTotal = (int) ProductStat::sum('visits');
        $clicksToday = (int) ProductStat::where('stat_date', $today)->sum('cta_clicks');
        $downloadsTotal = (int) ProductStat::sum('downloads');

        $top = Product::query()
            ->withSum('stats as total_visits', 'visits')
            ->orderByDesc('total_visits')
            ->first();

        return [
            Stat::make('Products', number_format($active))
                ->description('Active product · landing page auto')
                ->icon(Heroicon::OutlinedCube)
                ->color('primary')
                ->url('/admin/products-dashboard'),

            Stat::make('Product Landing Visits', number_format($visitsTotal))
                ->description("আজ {$visitsToday} · মোট {$visitsTotal}")
                ->icon(Heroicon::OutlinedEye)
                ->color('success')
                ->url('/admin/products-dashboard'),

            Stat::make('Product CTA Clicks / Downloads', number_format($downloadsTotal))
                ->description("আজ click {$clicksToday} · মোট download {$downloadsTotal}" . ($top ? " · Top: {$top->title}" : ''))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('warning')
                ->url('/admin/products-dashboard'),
        ];
    }
}
