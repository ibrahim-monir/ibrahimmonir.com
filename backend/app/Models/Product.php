<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'short_desc', 'description', 'image', 'logo',
        'preview_url', 'demo_url', 'price', 'price_label', 'cta_label', 'cta_url',
        'cta_type', 'tags', 'features', 'faqs', 'sort_order',
        'is_active', 'is_featured', 'downloads',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function stats(): HasMany
    {
        return $this->hasMany(ProductStat::class);
    }

    /** Public landing URL — auto-created for every admin product. */
    public function landingUrl(): string
    {
        return 'https://ibrahimmonir.com/products/' . $this->slug;
    }

    /** @return string[] */
    public function tagList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tags))));
    }

    /** @return string[] */
    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->features))));
    }

    /** @return array<int, array{q: string, a: string}> */
    public function faqList(): array
    {
        $faqs = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->faqs) as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, '|')) {
                continue;
            }
            [$q, $a] = array_map('trim', explode('|', $line, 2));
            if ($q !== '' && $a !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        return $faqs;
    }

    public function displayPrice(): string
    {
        if ($this->price_label) {
            return $this->price_label;
        }

        return (float) $this->price > 0 ? '$' . rtrim(rtrim(number_format((float) $this->price, 2), '0'), '.') : 'Free';
    }
}
