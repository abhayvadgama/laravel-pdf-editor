<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">

    <!-- Homepage -->
    <url>
        <loc>{{ config('app.url') }}/</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    <!-- Editor -->
    <url>
        <loc>{{ config('app.url') }}/editor</loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>

    <!-- SEO Landing Pages -->
    @foreach($pages as $page)
    <url>
        <loc>{{ config('app.url') }}/{{ $page->slug }}</loc>
        <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    <!-- Static SEO Pages -->
    @foreach(['edit-pdf-online','add-text-to-pdf','highlight-pdf-online','sign-pdf-online','annotate-pdf-online','draw-on-pdf','free-pdf-editor','online-pdf-editor','pdf-editor-for-students','pdf-editor-for-lawyers','pdf-editor-for-teachers','pdf-editor-for-businesses','pdf-editor-for-freelancers'] as $slug)
    <url>
        <loc>{{ config('app.url') }}/{{ $slug }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    <!-- Blog -->
    <url>
        <loc>{{ config('app.url') }}/blog</loc>
        <changefreq>daily</changefreq>
        <priority>0.7</priority>
    </url>

    @foreach($blogs as $blog)
    <url>
        <loc>{{ config('app.url') }}/blog/{{ $blog->slug }}</loc>
        <lastmod>{{ $blog->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach
</urlset>
