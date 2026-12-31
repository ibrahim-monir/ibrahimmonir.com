<?php

namespace Tests\Feature;

use App\Models\AmanatDownload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AmanatDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_human_download_is_counted_and_redirects_to_apk(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/120 Mobile'])
            ->get('/api/amanat/download')
            ->assertRedirect('/amanat/amanat.apk');

        $this->assertSame(1, AmanatDownload::totalCount());
        $this->assertSame(1, AmanatDownload::todayCount());
    }

    public function test_bot_download_redirects_but_is_not_counted(): void
    {
        $this->withHeaders(['User-Agent' => 'facebookexternalhit/1.1'])
            ->get('/api/amanat/download')
            ->assertRedirect('/amanat/amanat.apk');

        $this->assertSame(0, AmanatDownload::totalCount());
    }

    public function test_public_stats_returns_total_and_today(): void
    {
        AmanatDownload::incrementToday();
        AmanatDownload::incrementToday();

        $this->getJson('/api/amanat/downloads')
            ->assertOk()
            ->assertJson(['total' => 2, 'today' => 2]);
    }
}
