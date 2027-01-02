<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Models\Product;
use App\Models\ProductStat;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

/**
 * SaaS-style Products Dashboard: gradient KPI cards with 7-day trend,
 * 14-day visit/click/download chart, and per-product cards (banner/logo,
 * conversion bar, trend) with search / category / status filter + sort.
 * Data source unchanged: Product + ProductStat daily counters.
 * Polled every 30s from the blade view (tab visible only).
 */
class ProductsDashboardPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Products Dashboard';
    protected static ?string $title = 'Products Dashboard';
    protected static string|\UnitEnum|null $navigationGroup = 'Products';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'products-dashboard';

    protected string $view = 'filament.pages.products-dashboard-page';

    public array $stats = [];

    // Toolbar state (Livewire-bound in the blade view).
    public string $search = '';
    public string $categoryFilter = 'all';
    public string $statusFilter = 'all';
    public string $sortBy = 'featured';

    public function mount(): void
    {
        $this->refreshStats();
    }

    public function updatedSearch(): void
    {
        $this->refreshStats();
    }

    public function updatedCategoryFilter(): void
    {
        $this->refreshStats();
    }

    public function updatedStatusFilter(): void
    {
        $this->refreshStats();
    }

    public function updatedSortBy(): void
    {
        $this->refreshStats();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->categoryFilter = 'all';
        $this->statusFilter = 'all';
        $this->sortBy = 'featured';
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

        $today = now('Asia/Dhaka')->startOfDay();
        $prev7From = $today->copy()->subDays(13)->toDateString();
        $prev7To = $today->copy()->subDays(7)->toDateString();

        $rows = $products->map(function (Product $p) use ($prev7From, $prev7To) {
            $summary = ProductStat::summaryFor($p->id);

            $prev7Visits = (int) ProductStat::query()
                ->where('product_id', $p->id)
                ->whereBetween('stat_date', [$prev7From, $prev7To])
                ->sum('visits');

            return [
                'id' => $p->id,
                'title' => $p->title,
                'slug' => $p->slug,
                'category_key' => $p->category,
                'category' => ProductForm::categories()[$p->category] ?? $p->category,
                'price_label' => $p->displayPrice(),
                'is_active' => (bool) $p->is_active,
                'is_featured' => (bool) $p->is_featured,
                'banner_url' => $this->mediaUrl($p->image),
                'logo_url' => $this->mediaUrl($p->logo),
                'landing_url' => $p->landingUrl(),
                'edit_url' => '/admin/products/' . $p->id . '/edit',
                'today' => $summary['today'],
                'last7' => $summary['last7'],
                'last30' => $summary['last30'],
                'total' => $summary['total'],
                'trend' => $this->trend($summary['last7']['visits'], $prev7Visits),
            ];
        })->all();

        // KPI totals always cover every product, filters only narrow the cards.
        $sum = fn (string $range, string $key) => array_sum(array_column(array_column($rows, $range), $key));
        $totalVisits = $sum('total', 'visits');
        $totalClicks = $sum('total', 'clicks');

        $prev7 = ProductStat::query()
            ->whereBetween('stat_date', [$prev7From, $prev7To])
            ->selectRaw('COALESCE(SUM(visits),0) as v, COALESCE(SUM(cta_clicks),0) as c, COALESCE(SUM(downloads),0) as d')
            ->first();

        $filtered = $this->applyFilters($rows);

        $this->stats = [
            'products' => $filtered,
            'count' => count($rows),
            'shown' => count($filtered),
            'active' => collect($rows)->where('is_active', true)->count(),
            'categories' => collect($rows)
                ->map(fn ($r) => ['key' => $r['category_key'], 'label' => $r['category']])
                ->unique('key')
                ->values()
                ->all(),
            'visits_today' => $sum('today', 'visits'),
            'visits_total' => $totalVisits,
            'visits_trend' => $this->trend($sum('last7', 'visits'), (int) ($prev7->v ?? 0)),
            'clicks_today' => $sum('today', 'clicks'),
            'clicks_total' => $totalClicks,
            'clicks_trend' => $this->trend($sum('last7', 'clicks'), (int) ($prev7->c ?? 0)),
            'downloads_today' => $sum('today', 'downloads'),
            'downloads_total' => $sum('total', 'downloads'),
            'downloads_trend' => $this->trend($sum('last7', 'downloads'), (int) ($prev7->d ?? 0)),
            'conversion' => $totalVisits > 0 ? round($totalClicks / $totalVisits * 100, 1) : 0,
            'days' => $this->last14Days($today),
            'updated_at' => now('Asia/Dhaka')->format('h:i:s A'),
        ];
    }

    /** Search + category + status filter, then sort. Card list only. */
    private function applyFilters(array $rows): array
    {
        $search = mb_strtolower(trim($this->search));

        $filtered = array_values(array_filter($rows, function ($r) use ($search) {
            if ($search !== '' && ! str_contains(mb_strtolower($r['title'] . ' ' . $r['slug'] . ' ' . $r['category']), $search)) {
                return false;
            }
            if ($this->categoryFilter !== 'all' && $r['category_key'] !== $this->categoryFilter) {
                return false;
            }
            if ($this->statusFilter === 'active' && ! $r['is_active']) {
                return false;
            }
            if ($this->statusFilter === 'inactive' && $r['is_active']) {
                return false;
            }

            return true;
        }));

        match ($this->sortBy) {
            'visits' => usort($filtered, fn ($a, $b) => $b['total']['visits'] <=> $a['total']['visits']),
            'downloads' => usort($filtered, fn ($a, $b) => $b['total']['downloads'] <=> $a['total']['downloads']),
            'conversion' => usort($filtered, fn ($a, $b) => $b['total']['conversion'] <=> $a['total']['conversion']),
            'name' => usort($filtered, fn ($a, $b) => strcasecmp($a['title'], $b['title'])),
            default => null, // featured: keep query order
        };

        return $filtered;
    }

    /** Last 14 Dhaka days, zero-filled: visits / clicks / downloads per day. */
    private function last14Days(Carbon $today): array
    {
        $from = $today->copy()->subDays(13)->toDateString();

        $byDate = ProductStat::query()
            ->where('stat_date', '>=', $from)
            ->groupBy('stat_date')
            ->selectRaw('stat_date, COALESCE(SUM(visits),0) as visits, COALESCE(SUM(cta_clicks),0) as clicks, COALESCE(SUM(downloads),0) as downloads')
            ->get()
            ->keyBy(fn ($r) => Carbon::parse($r->stat_date)->toDateString());

        $days = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $row = $byDate->get($date->toDateString());
            $days[] = [
                'date' => $date->format('d M'),
                'visits' => (int) ($row->visits ?? 0),
                'clicks' => (int) ($row->clicks ?? 0),
                'downloads' => (int) ($row->downloads ?? 0),
            ];
        }

        return $days;
    }

    /**
     * 7-day trend vs the previous 7 days.
     *
     * @return array{dir: string, pct: ?float, label: string}
     */
    private function trend(int $current, int $previous): array
    {
        if ($previous === 0) {
            return $current > 0
                ? ['dir' => 'up', 'pct' => null, 'label' => 'নতুন ↑']
                : ['dir' => 'flat', 'pct' => 0.0, 'label' => '— 0%'];
        }

        $pct = round(($current - $previous) / $previous * 100, 1);

        return [
            'dir' => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat'),
            'pct' => $pct,
            'label' => ($pct > 0 ? '↑ +' : ($pct < 0 ? '↓ ' : '— ')) . $pct . '%',
        ];
    }

    /** Stored media path → public URL (site-root path, storage path, or full URL). */
    private function mediaUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, '/')) {
            return 'https://ibrahimmonir.com' . $path;
        }

        return 'https://ibrahimmonir.com/storage/' . ltrim($path, '/');
    }
}
