<?php

namespace App\Repositories;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class BlogRepository
{
    public function published(int $perPage = 10): LengthAwarePaginator
    {
        return Blog::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Blog
    {
        return Cache::remember("blog_{$slug}", 3600, function () use ($slug) {
            return Blog::published()->with('category')->where('slug', $slug)->first();
        });
    }

    public function recent(int $limit = 5): Collection
    {
        return Cache::remember("blog_recent_{$limit}", 1800, fn () =>
            Blog::published()->with('category')->orderByDesc('published_at')->limit($limit)->get()
        );
    }

    public function byCategory(string $slug, int $perPage = 10): LengthAwarePaginator
    {
        return Blog::published()
            ->whereHas('category', fn ($q) => $q->where('slug', $slug))
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate($perPage);
    }

    public function allCategories(): Collection
    {
        return Cache::remember('blog_categories', 3600, fn () =>
            BlogCategory::withCount(['blogs' => fn ($q) => $q->published()])->get()
        );
    }
}
