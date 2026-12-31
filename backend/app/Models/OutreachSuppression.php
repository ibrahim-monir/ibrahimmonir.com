<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OutreachSuppression extends Model
{
    protected $fillable = ['email', 'reason'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $suppression) {
            $suppression->email = Str::lower(trim((string) $suppression->email));
        });
    }

    public static function suppress(string $email, string $reason = 'manual'): self
    {
        return static::firstOrCreate(
            ['email' => Str::lower(trim($email))],
            ['reason' => $reason],
        );
    }

    public static function isSuppressed(string $email): bool
    {
        return static::where('email', Str::lower(trim($email)))->exists();
    }
}
