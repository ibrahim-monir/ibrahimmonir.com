<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductStat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductLandingTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'title' => 'Test Product',
            'slug' => 'test-product',
            'category' => 'wordpress',
            'short_desc' => 'A test product.',
            'price' => 0,
            'price_label' => 'Free',
            'cta_label' => 'Get It',
            'cta_url' => 'https://github.com/example/test',
            'cta_type' => 'github',
            'tags' => 'WordPress, PHP',
            'features' => "Feature one\nFeature two",
            'faqs' => "Is it free?|Yes.",
            'is_active' => true,
        ], $overrides));
    }

    public function test_products_index_and_show_include_landing_data(): void
    {
        $this->makeProduct();

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'test-product')
            ->assertJsonPath('data.0.landing_url', '/products/test-product')
            ->assertJsonPath('data.0.price_label', 'Free');

        $this->getJson('/api/products/test-product')
            ->assertOk()
            ->assertJsonPath('product.features.0', 'Feature one')
            ->assertJsonPath('product.faqs.0.q', 'Is it free?');
    }

    public function test_visit_counts_unique_once_per_day_and_ignores_bots(): void
    {
        $product = $this->makeProduct();
        $ua = ['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0) Chrome/120'];

        $this->withHeaders($ua)->postJson('/api/products/test-product/visit')->assertOk();
        $this->withHeaders($ua)->postJson('/api/products/test-product/visit')->assertOk();
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->postJson('/api/products/test-product/visit')->assertOk();

        $stat = ProductStat::where('product_id', $product->id)->first();
        $this->assertSame(2, $stat->visits);
        $this->assertSame(1, $stat->unique_visits);
    }

    public function test_go_counts_click_and_download_then_redirects(): void
    {
        $product = $this->makeProduct();

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Chrome/120'])
            ->get('/api/products/test-product/go')
            ->assertRedirect('https://github.com/example/test');

        $stat = ProductStat::where('product_id', $product->id)->first();
        $this->assertSame(1, $stat->cta_clicks);
        $this->assertSame(1, $stat->downloads);
        $this->assertSame(1, $product->fresh()->downloads);
    }
}
