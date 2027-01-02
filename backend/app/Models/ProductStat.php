<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * Per-product daily counters: landing visits (unique via salted daily
 * hash — no IP/UA stored), CTA clicks and downloads. Asia/Dhaka days,
 * same privacy pattern as AmanatVisit.
 */
class ProductStat extends Model
{
    protected $fillable = ['product_id', 'stat_date', 'visits', 'unique_visits', 'cta_clicks', 'downloads'];

    protected $casts = [
        'stat_date' => 'date',
        'visits' => 'integer',
        'unique_visits' => 'integer',
        'cta_clicks' => 'integer',
        'downloads' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function todayDhaka(): string
    {
        return now('Asia/Dhaka')->toDateString();
    }

    private static function ensureToday(int $productId): string
    {
        $today = self::todayDhaka();

        static::query()->insertOrIgnore([
            'product_id' => $productId,
            'stat_date' => $today,
            'visits' => 0,
            'unique_visits' => 0,
            'cta_clicks' => 0,
            'downloads' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $today;
    }

    public static function recordVisit(int $productId, ?string $dailyHash = null): void
    {
        $today = self::ensureToday($productId);

        static::query()->where('product_id', $productId)->where('stat_date', $today)->increment('visits');

        if ($dailyHash) {
            $inserted = DB::table('product_visit_hashes')->insertOrIgnore([
                'product_id' => $productId,
                'stat_date' => $today,
                'hash' => $dailyHash,
            ]);

            if ($inserted) {
                static::query()->where('product_id', $productId)->where('stat_date', $today)->increment('unique_visits');
            }
        }
    }

    public static function recordClick(int $productId, bool $isDownload = false): void
    {
        $today = self::ensureToday($productId);

        static::query()->where('product_id', $productId)->where('stat_date', $today)->increment('cta_clicks');

        if ($isDownload) {
            static::query()->where('product_id', $productId)->where('stat_date', $today)->increment('downloads');
            Product::query()->where('id', $productId)->increment('downloads');
        }
    }

    /**
     * Summary for one product: today / last 7d / last 30d / total.
     *
     * @return array<string, array{visits: int, unique: int, clicks: int, downloads: int, conversion: float}>
     */
    public static function summaryFor(int $productId): array
    {
        $today = now('Asia/Dhaka')->startOfDay();

        $ranges = [
            'today' => $today->toDateString(),
            'last7' => $today->copy()->subDays(6)->toDateString(),
            'last30' => $today->copy()->subDays(29)->toDateString(),
            'total' => null,
        ];

        $out = [];
        foreach ($ranges as $key => $from) {
            $row = static::query()
                ->where('product_id', $productId)
                ->when($from, fn ($q) => $q->where('stat_date', '>=', $from))
                ->selectRaw('COALESCE(SUM(visits),0) as visits, COALESCE(SUM(unique_visits),0) as uniq, COALESCE(SUM(cta_clicks),0) as clicks, COALESCE(SUM(downloads),0) as downloads')
                ->first();

            $visits = (int) ($row->visits ?? 0);
            $clicks = (int) ($row->clicks ?? 0);
            $out[$key] = [
                'visits' => $visits,
                'unique' => (int) ($row->uniq ?? 0),
                'clicks' => $clicks,
                'downloads' => (int) ($row->downloads ?? 0),
                'conversion' => $visits > 0 ? round($clicks / $visits * 100, 1) : 0.0,
            ];
        }

        return $out;
    }
}
