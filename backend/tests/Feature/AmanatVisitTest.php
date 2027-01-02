<?php

namespace Tests\Feature;

use App\Models\AmanatVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AmanatVisitTest extends TestCase
{
    use RefreshDatabase;

    private string $ua = 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 Chrome/120 Mobile Safari/537.36';

    public function test_human_visit_is_counted_without_exposing_totals(): void
    {
        $this->withHeaders(['User-Agent' => $this->ua])
            ->postJson('/api/amanat/visit')
            ->assertOk()
            ->assertExactJson(['ok' => true]);

        $this->assertSame(1, AmanatVisit::totalCount());
        $this->assertSame(1, AmanatVisit::todayUnique());
    }

    public function test_same_visitor_again_counts_visit_but_not_unique(): void
    {
        $this->withHeaders(['User-Agent' => $this->ua])->postJson('/api/amanat/visit')->assertOk();
        $this->withHeaders(['User-Agent' => $this->ua])->postJson('/api/amanat/visit')->assertOk();

        $this->assertSame(2, AmanatVisit::totalCount());
        $this->assertSame(1, AmanatVisit::totalUnique());
    }

    public function test_bot_visit_is_not_counted(): void
    {
        $this->withHeaders(['User-Agent' => 'facebookexternalhit/1.1'])
            ->postJson('/api/amanat/visit')
            ->assertOk();

        $this->assertSame(0, AmanatVisit::totalCount());
    }
}
