<?php

namespace App\Repositories;

use App\Models\SeoPage;
use Illuminate\Support\Facades\Cache;

class SeoRepository
{
    public function findBySlug(string $slug): ?SeoPage
    {
        return Cache::remember("seo_page_{$slug}", 3600, function () use ($slug) {
            return SeoPage::active()->where('slug', $slug)->first();
        });
    }

    public function all(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('seo_pages_all', 3600, fn () => SeoPage::active()->get());
    }

    public function upsert(string $slug, array $data): SeoPage
    {
        Cache::forget("seo_page_{$slug}");
        Cache::forget('seo_pages_all');

        return SeoPage::updateOrCreate(['slug' => $slug], $data);
    }
}
