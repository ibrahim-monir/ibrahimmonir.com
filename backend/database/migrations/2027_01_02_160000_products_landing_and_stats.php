<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'logo')) {
                $table->string('logo')->nullable();
            }
            if (! Schema::hasColumn('products', 'price_label')) {
                $table->string('price_label')->nullable();
            }
            if (! Schema::hasColumn('products', 'cta_label')) {
                $table->string('cta_label')->nullable();
            }
            if (! Schema::hasColumn('products', 'cta_url')) {
                $table->string('cta_url')->nullable();
            }
            if (! Schema::hasColumn('products', 'cta_type')) {
                // download | github | demo | request
                $table->string('cta_type')->default('download');
            }
            if (! Schema::hasColumn('products', 'tags')) {
                $table->text('tags')->nullable(); // comma separated
            }
            if (! Schema::hasColumn('products', 'features')) {
                $table->text('features')->nullable(); // one per line
            }
            if (! Schema::hasColumn('products', 'faqs')) {
                $table->text('faqs')->nullable(); // "Question|Answer" per line
            }
            if (! Schema::hasColumn('products', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0);
            }
        });

        if (! Schema::hasTable('product_stats')) {
            Schema::create('product_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->date('stat_date');
                $table->unsignedInteger('visits')->default(0);
                $table->unsignedInteger('unique_visits')->default(0);
                $table->unsignedInteger('cta_clicks')->default(0);
                $table->unsignedInteger('downloads')->default(0);
                $table->timestamps();
                $table->unique(['product_id', 'stat_date']);
            });
        }

        // Daily unique-visitor hashes only — no IP / user-agent stored.
        if (! Schema::hasTable('product_visit_hashes')) {
            Schema::create('product_visit_hashes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->date('stat_date');
                $table->char('hash', 64);
                $table->unique(['product_id', 'stat_date', 'hash']);
            });
        }

        $this->seedExistingProducts();
    }

    /**
     * Move the 6 products that were hardcoded in the frontend into the
     * admin, so list + landing pages render from DB data. Idempotent by
     * slug; existing admin edits (title/description/image) are preserved —
     * only the new landing fields are filled when empty.
     */
    private function seedExistingProducts(): void
    {
        $now = now();

        $products = [
            [
                'title' => 'Amanat — Savings Challenge App (আমানত)',
                'slug' => 'amanat-savings-challenge-app',
                'category' => 'android-app',
                'short_desc' => '365-day savings challenge: save ৳1 on day 1, ৳2 on day 2... ৳66,795 in a year. Fully offline Bangla UI, smart reminders, streaks, family profiles and optional Google Drive sync.',
                'description' => '<p>Most people want to save but fail to build the habit because the starting amount feels heavy and tracking is boring. Amanat (আমানত) turns saving into a simple daily challenge: deposit the day\'s number in taka — ৳1 on day 1, ৳2 on day 2, up to ৳365 on day 365 — and finish the year with ৳66,795. Prefer a flat amount? The alternative plan of ৳183 per day reaches the same total.</p><p>The app auto-splits any deposit across upcoming days, suggests today\'s amount with a catch-up plan if you fall behind, and keeps motivation high with streaks, milestones, smart reminders, a monthly report card and a home-screen widget. Up to 3 family profiles on one phone, PIN and fingerprint lock, dark mode, and Bangla/English UI.</p><p>Privacy first: your savings data stays on your phone. Optional Google Drive sync uses your own Drive folder.</p>',
                'image' => '/amanat/feature-graphic.png',
                'logo' => '/amanat/amanat-logo.png',
                'price' => 0,
                'price_label' => 'Free',
                'cta_label' => 'Download App · Free',
                'cta_url' => '/amanat',
                'cta_type' => 'demo',
                'tags' => 'Android, Offline-first, Bangla UI',
                'features' => "Day-wise savings plan — ৳1 to ৳365, total ৳66,795 in a year\nEqual ৳183/day alternative plan\nDeposit auto-splits across upcoming days\nStreaks, milestones and smart reminders\nUp to 3 family profiles, PIN + fingerprint lock\nFully offline — data stays on your phone\nOptional Google Drive sync to your own folder\niPhone/web version available",
                'faqs' => "Is Amanat really free?|Yes — completely free, no ads, no account needed.\nDoes it work offline?|Yes, fully offline. Your data stays on your phone; Google Drive sync is optional.\nI have an iPhone — can I use it?|Yes, open the iPhone/web version from the Amanat page and add it to your home screen.",
                'preview_url' => 'https://ibrahimmonir.com/amanat',
                'demo_url' => 'https://ibrahimmonir.com/amanat',
                'is_featured' => 1,
                'sort_order' => 1,
            ],
            [
                'title' => 'Smart Blogger Toolkit',
                'slug' => 'smart-blogger-toolkit',
                'category' => 'wordpress',
                'short_desc' => 'Modular toolkit for bloggers: reading time, SEO basics, auto table of contents, related posts, Rank Math integration and a redirect manager.',
                'description' => '<p>Smart Blogger Toolkit bundles the small tools every WordPress blog needs into one lightweight, modular plugin. Turn on only the modules you use — nothing extra loads.</p>',
                'image' => '/products-img/smart-blogger-toolkit-banner.svg',
                'logo' => '/products-img/smart-blogger-toolkit-logo.png',
                'price' => 0,
                'price_label' => 'Free',
                'cta_label' => 'Get It · On GitHub',
                'cta_url' => 'https://github.com/ibrahim-monir/smart-blogger-toolkit',
                'cta_type' => 'github',
                'tags' => 'WordPress, PHP',
                'features' => "Reading time badge\nAuto table of contents\nRelated posts\nSEO basics + Rank Math integration\nRedirect manager\nModular — enable only what you need",
                'faqs' => "Is it free?|Yes, free and open source on GitHub.\nWill it slow down my site?|No — modules load only when enabled.",
                'preview_url' => 'https://github.com/ibrahim-monir/smart-blogger-toolkit',
                'demo_url' => null,
                'is_featured' => 1,
                'sort_order' => 2,
            ],
            [
                'title' => 'Smart WP Migration',
                'slug' => 'smart-wp-migration',
                'category' => 'wordpress',
                'short_desc' => 'Back up, export and import a full WordPress site (database + files) as a single .wpress package.',
                'description' => '<p>Move a complete WordPress site between hosts or domains with one package file — database, themes, plugins and uploads included.</p>',
                'image' => '/products-img/smart-wp-migration-banner.svg',
                'logo' => '/products-img/smart-wp-migration-logo.png',
                'price' => 0,
                'price_label' => 'Free',
                'cta_label' => 'Get It · On GitHub',
                'cta_url' => 'https://github.com/ibrahim-monir/smart-wp-migration',
                'cta_type' => 'github',
                'tags' => 'WordPress, PHP',
                'features' => "Full backup — database + files\nSingle .wpress package export\nOne-click import on the new host\nWorks for host moves and domain changes",
                'faqs' => "Is it free?|Yes, free and open source on GitHub.",
                'preview_url' => 'https://github.com/ibrahim-monir/smart-wp-migration',
                'demo_url' => null,
                'is_featured' => 0,
                'sort_order' => 3,
            ],
            [
                'title' => 'Ultra Addons for Side Cart',
                'slug' => 'ultra-addons-for-side-cart',
                'category' => 'woocommerce',
                'short_desc' => '10+ add-ons for the WooCommerce side cart: extra cart features and upsells.',
                'description' => '<p>Supercharge the WooCommerce side cart with 10+ add-ons that help shoppers buy more without leaving the page.</p>',
                'image' => '/products-img/ultra-addons-side-cart-banner.svg',
                'logo' => '/products-img/ultra-addons-side-cart-logo.png',
                'price' => 0,
                'price_label' => 'Free',
                'cta_label' => 'Get It · On GitHub',
                'cta_url' => 'https://github.com/ibrahim-monir/Ultra-Addons-for-Side-Cart-Woocommerce',
                'cta_type' => 'github',
                'tags' => 'WooCommerce, PHP, JS',
                'features' => "10+ side-cart add-ons\nUpsell blocks inside the cart\nExtra cart features without code\nLightweight and theme-friendly",
                'faqs' => "Is it free?|Yes, free and open source on GitHub.",
                'preview_url' => 'https://github.com/ibrahim-monir/Ultra-Addons-for-Side-Cart-Woocommerce',
                'demo_url' => null,
                'is_featured' => 0,
                'sort_order' => 4,
            ],
            [
                'title' => 'BOGO Offer with Badge',
                'slug' => 'bogo-offer-with-badge',
                'category' => 'woocommerce',
                'short_desc' => 'Buy-one-get-one offers with product badges that highlight the deal on shop and product pages.',
                'description' => '<p>Run buy-one-get-one offers in WooCommerce and highlight them with eye-catching badges on shop and product pages so customers never miss the deal.</p>',
                'image' => '/products-img/bogo-offer-badge-banner.svg',
                'logo' => '/products-img/bogo-offer-badge-logo.png',
                'price' => 0,
                'price_label' => 'Free',
                'cta_label' => 'Get It · On GitHub',
                'cta_url' => 'https://github.com/ibrahim-monir/bogo-offer-with-badge',
                'cta_type' => 'github',
                'tags' => 'WooCommerce, PHP',
                'features' => "Buy-one-get-one offer rules\nProduct badges on shop + product pages\nHighlights the deal where customers look",
                'faqs' => "Is it free?|Yes, free and open source on GitHub.",
                'preview_url' => 'https://github.com/ibrahim-monir/bogo-offer-with-badge',
                'demo_url' => null,
                'is_featured' => 0,
                'sort_order' => 5,
            ],
            [
                'title' => 'Smart FSFSP',
                'slug' => 'smart-fsfsp',
                'category' => 'woocommerce',
                'short_desc' => 'Free-shipping rules for WooCommerce with an admin settings screen: set thresholds and conditions without code.',
                'description' => '<p>Smart FSFSP lets WooCommerce store owners set free-shipping thresholds and conditions from a clean admin settings screen — no code needed.</p>',
                'image' => '/products-img/smart-fsfsp-banner.svg',
                'logo' => '/products-img/smart-fsfsp-logo.png',
                'price' => 0,
                'price_label' => 'Ask',
                'cta_label' => 'Get It · On request',
                'cta_url' => '/contact',
                'cta_type' => 'request',
                'tags' => 'WooCommerce, PHP',
                'features' => "Free-shipping thresholds and conditions\nClean admin settings screen\nNo code needed",
                'faqs' => "How do I get it?|Send a request from the contact page and I will share the details.",
                'preview_url' => null,
                'demo_url' => null,
                'is_featured' => 0,
                'sort_order' => 6,
            ],
        ];

        foreach ($products as $data) {
            $existing = DB::table('products')->where('slug', $data['slug'])->first();

            if ($existing) {
                // Fill only empty landing fields — never overwrite admin edits.
                $fill = [];
                foreach (['logo', 'price_label', 'cta_label', 'cta_url', 'tags', 'features', 'faqs'] as $field) {
                    if (empty($existing->{$field}) && ! empty($data[$field])) {
                        $fill[$field] = $data[$field];
                    }
                }
                if (empty($existing->sort_order)) {
                    $fill['sort_order'] = $data['sort_order'];
                }
                if (($existing->cta_type ?? 'download') === 'download' && $data['cta_type'] !== 'download') {
                    $fill['cta_type'] = $data['cta_type'];
                }
                // Amanat was categorised "system" before app categories existed.
                if ($data['slug'] === 'amanat-savings-challenge-app' && $existing->category === 'system') {
                    $fill['category'] = 'android-app';
                }
                if ($fill) {
                    $fill['updated_at'] = $now;
                    DB::table('products')->where('id', $existing->id)->update($fill);
                }
                continue;
            }

            DB::table('products')->insert(array_merge($data, [
                'is_active' => 1,
                'downloads' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_visit_hashes');
        Schema::dropIfExists('product_stats');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['logo', 'price_label', 'cta_label', 'cta_url', 'cta_type', 'tags', 'features', 'faqs', 'sort_order']);
        });
    }
};
