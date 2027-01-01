<?php

namespace Tests\Feature;

use App\Models\AmanatDownload;
use App\Models\AmanatRelease;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AmanatReleaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_version_json_returns_seeded_shape(): void
    {
        $this->getJson('/amanat/version.json')
            ->assertOk()
            ->assertJsonStructure(['versionName', 'versionCode', 'changelog_bn', 'changelog_en', 'download_url'])
            ->assertJson(['versionName' => '3.4', 'versionCode' => 9]);
    }

    public function test_version_json_returns_latest_release(): void
    {
        AmanatRelease::create([
            'version_name' => '3.5', 'version_code' => 10,
            'changelog_bn' => 'নতুন', 'changelog_en' => 'New',
            'download_url' => 'https://ibrahimmonir.com/amanat',
            'released_at' => now(),
        ]);

        $this->getJson('/amanat/version.json')
            ->assertOk()
            ->assertJson(['versionName' => '3.5', 'versionCode' => 10]);
    }

    public function test_download_still_counts_and_redirects_without_uploaded_apk(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/120 Mobile'])
            ->get('/api/amanat/download')
            ->assertRedirect('/amanat/amanat.apk');

        $this->assertSame(1, AmanatDownload::totalCount());
    }
}
