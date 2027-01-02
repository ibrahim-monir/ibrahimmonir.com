<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|facebot|preview|headless|pingdom|uptimerobot|whatsapp|telegram|discord|twitter|linkedin|embedly|quora|pinterest|semrush|ahrefs|mj12|dotbot|petalbot|bytespider|gptbot|claudebot|ccbot/i';

    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(min((int) $request->input('per_page', 100), 100));

        $products->getCollection()->transform(fn (Product $p) => $this->present($p));

        return response()->json($products)
            ->header('Cache-Control', 'public, max-age=60');
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $others = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(3)
            ->get()
            ->map(fn (Product $p) => $this->present($p));

        return response()->json([
            'product' => $this->present($product, full: true),
            'others' => $others,
        ])->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Count one landing visit (humans only, salted daily hash for the
     * unique count — no IP/UA stored, totals stay admin-only).
     */
    public function visit(Request $request, string $slug): JsonResponse
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->first();

        if ($product && $this->isHuman($request)) {
            $hash = hash('sha256', implode('|', [
                ProductStat::todayDhaka(),
                $product->id,
                (string) $request->ip(),
                (string) $request->userAgent(),
                (string) config('app.key'),
            ]));

            ProductStat::recordVisit($product->id, $hash);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Tracked CTA: count the click (and download for download/github
     * CTAs), then send the visitor to the product's CTA target.
     */
    public function go(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $target = $product->cta_url ?: $product->demo_url ?: $product->preview_url ?: '/contact';

        if ($this->isHuman($request)) {
            ProductStat::recordClick(
                $product->id,
                in_array($product->cta_type, ['download', 'github'], true)
            );
        }

        return redirect($target, 302);
    }

    private function isHuman(Request $request): bool
    {
        $ua = (string) $request->userAgent();

        return $ua !== '' && ! preg_match(self::BOT_PATTERN, $ua);
    }

    private function present(Product $p, bool $full = false): array
    {
        $data = [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'category' => $p->category,
            'short_desc' => $p->short_desc,
            'image' => $p->image,
            'logo' => $p->logo,
            'price' => $p->price,
            'price_label' => $p->displayPrice(),
            'cta_label' => $p->cta_label,
            'cta_url' => $p->cta_url,
            'cta_type' => $p->cta_type,
            'tags' => $p->tagList(),
            'is_featured' => (bool) $p->is_featured,
            'downloads' => (int) $p->downloads,
            'landing_url' => '/products/' . $p->slug,
        ];

        if ($full) {
            $data['description'] = $p->description;
            $data['features'] = $p->featureList();
            $data['faqs'] = $p->faqList();
            $data['preview_url'] = $p->preview_url;
            $data['demo_url'] = $p->demo_url;
        }

        return $data;
    }
}
