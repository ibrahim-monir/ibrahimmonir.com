<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmanatDownload extends Model
{
    protected $fillable = ['download_date', 'count'];

    protected $casts = [
        'download_date' => 'date',
        'count' => 'integer',
    ];

    public static function todayDhaka(): string
    {
        return now('Asia/Dhaka')->toDateString();
    }

    /** Atomically increment today's (Asia/Dhaka) counter, creating the row if needed. */
    public static function incrementToday(): void
    {
        $today = self::todayDhaka();

        static::query()->insertOrIgnore([
            'download_date' => $today,
            'count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        static::query()->where('download_date', $today)->increment('count');
    }

    public static function totalCount(): int
    {
        return (int) static::query()->sum('count');
    }

    public static function todayCount(): int
    {
        return (int) static::query()
            ->where('download_date', self::todayDhaka())
            ->value('count');
    }
}
