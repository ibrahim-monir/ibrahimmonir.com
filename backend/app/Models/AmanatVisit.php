<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AmanatVisit extends Model
{
    protected $fillable = ['visit_date', 'count', 'unique_count'];

    protected $casts = [
        'visit_date' => 'date',
        'count' => 'integer',
        'unique_count' => 'integer',
    ];

    public static function todayDhaka(): string
    {
        return now('Asia/Dhaka')->toDateString();
    }

    /**
     * Record one landing visit. $dailyHash is a salted sha256 of
     * date+IP+UA computed by the controller — raw IP/UA never stored.
     * Same hash again today counts as a visit but not a new unique.
     */
    public static function recordVisit(?string $dailyHash = null): void
    {
        $today = self::todayDhaka();

        static::query()->insertOrIgnore([
            'visit_date' => $today,
            'count' => 0,
            'unique_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        static::query()->where('visit_date', $today)->increment('count');

        if ($dailyHash) {
            $inserted = DB::table('amanat_visit_hashes')->insertOrIgnore([
                'visit_date' => $today,
                'hash' => $dailyHash,
            ]);

            if ($inserted) {
                static::query()->where('visit_date', $today)->increment('unique_count');
            }
        }
    }

    public static function totalCount(): int
    {
        return (int) static::query()->sum('count');
    }

    public static function todayCount(): int
    {
        return (int) static::query()->where('visit_date', self::todayDhaka())->value('count');
    }

    public static function totalUnique(): int
    {
        return (int) static::query()->sum('unique_count');
    }

    public static function todayUnique(): int
    {
        return (int) static::query()->where('visit_date', self::todayDhaka())->value('unique_count');
    }
}
