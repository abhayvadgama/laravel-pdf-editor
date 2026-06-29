<?php

namespace App\Services;

use App\Models\Blog;
use App\Repositories\BlogRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BlogService
{
    public function __construct(
        private readonly BlogRepository $blogRepository
    ) {}

    public function getPublished(int $perPage = 10): LengthAwarePaginator
    {
        return $this->blogRepository->published($perPage);
    }

    public function getBySlug(string $slug): ?Blog
    {
        return $this->blogRepository->findBySlug($slug);
    }

    public function getRecent(int $limit = 5): Collection
    {
        return $this->blogRepository->recent($limit);
    }

    public function getCategories(): Collection
    {
        return $this->blogRepository->allCategories();
    }

    public function buildArticleSchema(Blog $blog): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog->title,
            'description' => $blog->excerpt,
            'datePublished' => $blog->published_at?->toIso8601String(),
            'dateModified' => $blog->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'PDF Editor Online',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'PDF Editor Online',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => config('app.url') . '/images/logo.png',
                ],
            ],
            'image' => $blog->featured_image,
            'url' => url("/blog/{$blog->slug}"),
        ];
    }

    public function generateTableOfContents(string $content): array
    {
        preg_match_all('/<h([2-3])[^>]*>(.*?)<\/h[2-3]>/i', $content, $matches);
        $toc = [];
        foreach ($matches[2] as $index => $heading) {
            $cleanHeading = strip_tags($heading);
            $anchor = \Illuminate\Support\Str::slug($cleanHeading);
            $toc[] = [
                'level' => (int) $matches[1][$index],
                'text' => $cleanHeading,
                'anchor' => $anchor,
            ];
        }
        return $toc;
    }
}
