<?php

namespace App\Services;

use App\Models\SeoPage;
use App\Repositories\SeoRepository;

class SeoService
{
    public function __construct(
        private readonly SeoRepository $seoRepository
    ) {}

    public function getPageMeta(string $slug): array
    {
        $page = $this->seoRepository->findBySlug($slug);

        if (!$page) {
            return $this->getDefaultMeta();
        }

        return [
            'title' => $page->meta_title,
            'description' => $page->meta_description,
            'keywords' => $page->meta_keywords,
            'canonical' => $page->canonical_url ?? url("/{$slug}"),
            'og_title' => $page->og_title ?? $page->meta_title,
            'og_description' => $page->og_description ?? $page->meta_description,
            'og_image' => $page->og_image ?? config('seo.og_image'),
            'schema' => $page->schema_json ?? [],
            'faq' => $page->faq_json ?? [],
            'content' => $page->content,
        ];
    }

    public function buildSoftwareApplicationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => 'PDF Editor Online',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
            'description' => 'Free online PDF editor. Add text, highlight, draw, sign and annotate PDF files online without registration.',
            'url' => config('app.url'),
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.8',
                'ratingCount' => '2847',
            ],
        ];
    }

    public function buildFaqSchema(array $faqs): array
    {
        if (empty($faqs)) {
            return [];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ], $faqs),
        ];
    }

    public function buildOrganizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'PDF Editor Online',
            'url' => config('app.url'),
            'logo' => config('app.url') . '/images/logo.png',
            'sameAs' => [],
        ];
    }

    public function buildBreadcrumbSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn ($item, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ], $items, array_keys($items)),
        ];
    }

    public function buildHowToSchema(string $name, array $steps): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => $name,
            'step' => array_map(fn ($step, $index) => [
                '@type' => 'HowToStep',
                'position' => $index + 1,
                'name' => $step['name'],
                'text' => $step['text'],
            ], $steps, array_keys($steps)),
        ];
    }

    private function getDefaultMeta(): array
    {
        return [
            'title' => 'Edit PDF Online Free - PDF Editor | PDF Editor Online',
            'description' => 'Free online PDF editor. Add text, highlight, draw, sign and annotate PDF files online. No registration required. Works in your browser.',
            'keywords' => 'edit pdf online, pdf editor, pdf annotator, free pdf editor, add text to pdf',
            'canonical' => config('app.url'),
            'og_title' => 'Edit PDF Online Free - PDF Editor Online',
            'og_description' => 'Free online PDF editor. Edit, annotate, sign PDF files online without registration.',
            'og_image' => config('app.url') . '/images/og-image.jpg',
            'schema' => [],
            'faq' => [],
            'content' => '',
        ];
    }
}
