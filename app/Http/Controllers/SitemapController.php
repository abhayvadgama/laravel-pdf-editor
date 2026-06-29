<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\SeoPage;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $content = Cache::remember('sitemap_xml', 3600, function () {
            $pages = SeoPage::active()->get();
            $blogs = Blog::published()->orderByDesc('updated_at')->get();

            return view('sitemap', compact('pages', 'blogs'))->render();
        });

        return response($content, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /pdf/\nDisallow: /storage/\n\nSitemap: " . route('sitemap') . "\n";
        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
