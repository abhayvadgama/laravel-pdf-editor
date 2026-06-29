<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use App\Services\SeoService;

class BlogController extends Controller
{
    public function __construct(
        private readonly BlogService $blogService,
        private readonly SeoService $seoService
    ) {}

    public function index()
    {
        $blogs = $this->blogService->getPublished(12);
        $categories = $this->blogService->getCategories();
        $meta = [
            'title' => 'PDF Editing Blog - Tips, Guides & Tutorials | PDF Editor Online',
            'description' => 'Learn how to edit PDF files online. Step-by-step guides, tips, and tutorials for PDF editing, signing, and annotating.',
            'canonical' => route('blog.index'),
            'og_title' => 'PDF Editing Blog - Tips & Tutorials',
            'og_description' => 'Expert guides on PDF editing, signing, and annotating.',
            'og_image' => config('app.url') . '/images/og-image.jpg',
        ];

        return view('blog.index', compact('blogs', 'categories', 'meta'));
    }

    public function show(string $slug)
    {
        $blog = $this->blogService->getBySlug($slug);
        abort_unless($blog, 404);

        $recent = $this->blogService->getRecent(4);
        $toc = $this->blogService->generateTableOfContents($blog->content);
        $schema = $this->blogService->buildArticleSchema($blog);

        $faqSchema = !empty($blog->faq_json)
            ? $this->seoService->buildFaqSchema($blog->faq_json)
            : null;

        $breadcrumb = $this->seoService->buildBreadcrumbSchema([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Blog', 'url' => route('blog.index')],
            ['name' => $blog->title, 'url' => route('blog.show', $slug)],
        ]);

        $meta = [
            'title' => $blog->meta_title ?? $blog->title . ' | PDF Editor Online',
            'description' => $blog->meta_description ?? $blog->excerpt,
            'canonical' => route('blog.show', $slug),
            'og_title' => $blog->title,
            'og_description' => $blog->excerpt,
            'og_image' => $blog->featured_image ?? config('app.url') . '/images/og-image.jpg',
        ];

        return view('blog.show', compact('blog', 'recent', 'toc', 'schema', 'faqSchema', 'breadcrumb', 'meta'));
    }

    public function category(string $slug)
    {
        $categories = $this->blogService->getCategories();
        $category = $categories->firstWhere('slug', $slug);
        abort_unless($category, 404);

        $blogs = app(\App\Repositories\BlogRepository::class)->byCategory($slug, 12);
        $meta = [
            'title' => $category['name'] . ' - PDF Editor Blog',
            'description' => "Browse {$category['name']} articles and guides on PDF editing.",
            'canonical' => route('blog.category', $slug),
            'og_title' => $category['name'] . ' - PDF Editor Blog',
            'og_description' => "Browse {$category['name']} articles on PDF editing.",
            'og_image' => config('app.url') . '/images/og-image.jpg',
        ];

        return view('blog.category', compact('blogs', 'category', 'categories', 'meta'));
    }
}
