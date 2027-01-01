<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmanatRelease extends Model
{
    protected $fillable = [
        'version_name', 'version_code', 'changelog_bn', 'changelog_en',
        'download_url', 'apk_path', 'released_at', 'created_by',
    ];

    protected $casts = [
        'version_code' => 'integer',
        'released_at' => 'datetime',
    ];

    public static function latestRelease(): ?self
    {
        return static::query()->orderByDesc('version_code')->first();
    }

    /** Exact public version.json shape the app expects. */
    public function toVersionArray(): array
    {
        return [
            'versionName' => $this->version_name,
            'versionCode' => (int) $this->version_code,
            'changelog_bn' => $this->changelog_bn ?? '',
            'changelog_en' => $this->changelog_en ?? '',
            'download_url' => $this->download_url ?: 'https://ibrahimmonir.com/amanat',
        ];
    }
}
