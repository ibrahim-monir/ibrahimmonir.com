<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Models\Product;
use App\Models\ProductStat;
use Filament\Pages\Page;

class ProductsDashboardPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Products Dashboard';
    protected static ?string $title = 'Products Dashboard';
    protected static string|\UnitEnum|null $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'products-dashboard';

    protected string $view = 'filament.pages.products-dashboard-page';

    public array $stats = [];

    public function mount(): void
    {
        $this->refreshStats();
    }

    /** Polled every 30s from the blade view (tab visible only). */
    public function refreshStats(): void
    {
        $products = Product::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $rows = $products->map(function (Product $p) {
            $summary = ProductStat::summaryFor($p->id);

            return [
                'id' => $p->id,
                'title' => $p->title,
                'slug' => $p->slug,
                'category' => ProductForm::categories()[$p->category] ?? $p->category,
                'price_label' => $p->displayPrice(),
                'is_active' => (bool) $p->is_active,
                'landing_url' => $p->landingUrl(),
                'edit_url' => '/admin/products/' . $p->id . '/edit',
                'today' => $summary['today'],
                'last7' => $summary['last7'],
                'last30' => $summary['last30'],
                'total' => $summary['total'],
            ];
        })->all();

        $sum = fn (string $range, string $key) => array_sum(array_column(array_column($rows, $range), $key));
        $totalVisits = $sum('total', 'visits');
        $totalClicks = $sum('total', 'clicks');

        $this->stats = [
            'products' => $rows,
            'count' => count($rows),
            'active' => collect($rows)->where('is_active', true)->count(),
            'visits_today' => $sum('today', 'visits'),
            'visits_total' => $totalVisits,
            'clicks_today' => $sum('today', 'clicks'),
            'clicks_total' => $totalClicks,
            'downloads_today' => $sum('today', 'downloads'),
            'downloads_total' => $sum('total', 'downloads'),
            'conversion' => $totalVisits > 0 ? round($totalClicks / $totalVisits * 100, 1) : 0,
            'updated_at' => now('Asia/Dhaka')->format('h:i:s A'),
        ];
    }
}
