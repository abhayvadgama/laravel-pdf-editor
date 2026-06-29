<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Repositories\SeoRepository;
use Illuminate\Http\Request;

class SeoPageController extends Controller
{
    public function __construct(
        private readonly SeoService $seoService,
        private readonly SeoRepository $seoRepository
    ) {}

    public function show(Request $request, string $slug)
    {
        $page = $this->seoRepository->findBySlug($slug);
        abort_unless($page, 404);

        $meta = $this->seoService->getPageMeta($slug);
        $schemas = [
            $this->seoService->buildSoftwareApplicationSchema(),
            $this->seoService->buildFaqSchema($meta['faq'] ?? []),
            $this->seoService->buildBreadcrumbSchema([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => $page->page_name, 'url' => url("/{$slug}")],
            ]),
        ];

        return view('pages.seo-landing', compact('meta', 'page', 'schemas', 'slug'));
    }

    public function tool(string $tool)
    {
        $tools = $this->getProgrammaticTools();
        $data = $tools[$tool] ?? null;
        abort_unless($data, 404);

        $meta = [
            'title' => $data['title'],
            'description' => $data['description'],
            'canonical' => url("/tools/{$tool}"),
            'og_title' => $data['title'],
            'og_description' => $data['description'],
            'og_image' => config('app.url') . '/images/og-image.jpg',
            'faq' => $data['faq'] ?? [],
            'content' => $data['content'] ?? '',
            'schema' => [],
        ];

        $schemas = [
            $this->seoService->buildSoftwareApplicationSchema(),
            $this->seoService->buildFaqSchema($meta['faq']),
        ];

        return view('pages.programmatic', compact('meta', 'schemas', 'data', 'tool'));
    }

    public function feature(string $feature)
    {
        $features = $this->getProgrammaticFeatures();
        $data = $features[$feature] ?? null;
        abort_unless($data, 404);

        $meta = [
            'title' => $data['title'],
            'description' => $data['description'],
            'canonical' => url("/features/{$feature}"),
            'og_title' => $data['title'],
            'og_description' => $data['description'],
            'og_image' => config('app.url') . '/images/og-image.jpg',
            'faq' => $data['faq'] ?? [],
            'content' => $data['content'] ?? '',
            'schema' => [],
        ];

        $schemas = [$this->seoService->buildSoftwareApplicationSchema()];
        return view('pages.programmatic', compact('meta', 'schemas', 'data', 'feature'));
    }

    public function solution(string $industry)
    {
        $solutions = $this->getProgrammaticSolutions();
        $data = $solutions[$industry] ?? null;
        abort_unless($data, 404);

        $meta = [
            'title' => $data['title'],
            'description' => $data['description'],
            'canonical' => url("/solutions/{$industry}"),
            'og_title' => $data['title'],
            'og_description' => $data['description'],
            'og_image' => config('app.url') . '/images/og-image.jpg',
            'faq' => $data['faq'] ?? [],
            'content' => $data['content'] ?? '',
            'schema' => [],
        ];

        $schemas = [$this->seoService->buildSoftwareApplicationSchema()];
        return view('pages.programmatic', compact('meta', 'schemas', 'data', 'industry'));
    }

    private function getProgrammaticTools(): array
    {
        return [
            'pdf-text-editor' => [
                'title' => 'PDF Text Editor Online - Add & Edit Text in PDF Free',
                'description' => 'Add, edit, and format text in PDF files online. Change font, size, color. Free PDF text editor, no registration.',
                'heading' => 'PDF Text Editor Online',
                'content' => 'Edit text in any PDF file directly in your browser.',
            ],
            'pdf-highlighter' => [
                'title' => 'PDF Highlighter Online - Highlight Text in PDF Free',
                'description' => 'Highlight text and areas in PDF online. Multiple highlight colors. Free PDF highlighter tool.',
                'heading' => 'PDF Highlighter Online',
                'content' => 'Highlight important sections in your PDF with multiple colors.',
            ],
            'pdf-signature' => [
                'title' => 'Add Signature to PDF Online Free - Sign PDF',
                'description' => 'Draw and add your signature to PDF files online. Free electronic signature tool for PDF.',
                'heading' => 'PDF Signature Tool',
                'content' => 'Sign your PDF documents online without printing or scanning.',
            ],
            'pdf-drawing-tool' => [
                'title' => 'Draw on PDF Online Free - PDF Drawing Tool',
                'description' => 'Draw, sketch, and annotate on PDF files online. Free PDF drawing tool with pencil and brush.',
                'heading' => 'PDF Drawing Tool',
                'content' => 'Draw freehand annotations on your PDF documents.',
            ],
        ];
    }

    private function getProgrammaticFeatures(): array
    {
        return [
            'add-text-to-pdf' => [
                'title' => 'Add Text to PDF Online Free - Type on PDF',
                'description' => 'Type and add text to any PDF file online. Change font, size, and color. No registration needed.',
                'heading' => 'Add Text to PDF',
                'content' => 'Add custom text to any location in your PDF document.',
            ],
            'pdf-annotation' => [
                'title' => 'PDF Annotation Tool Online - Annotate PDF Free',
                'description' => 'Annotate PDF files with text, highlights, drawings and shapes online. Free PDF annotation tool.',
                'heading' => 'PDF Annotation',
                'content' => 'Add annotations, comments, and markup to your PDF files.',
            ],
            'pdf-shapes' => [
                'title' => 'Add Shapes to PDF Online - Rectangle, Circle, Arrow',
                'description' => 'Add geometric shapes to PDF files online. Rectangle, circle, arrow, and line tools. Free.',
                'heading' => 'PDF Shape Tools',
                'content' => 'Add rectangles, circles, arrows, and lines to your PDF.',
            ],
        ];
    }

    private function getProgrammaticSolutions(): array
    {
        return [
            'legal' => [
                'title' => 'PDF Editor for Lawyers & Legal Professionals - Free',
                'description' => 'Edit legal PDF documents online. Add annotations, signatures, highlights to contracts and agreements.',
                'heading' => 'PDF Editor for Legal Professionals',
                'content' => 'Streamline your legal document workflow with our free PDF editor.',
            ],
            'education' => [
                'title' => 'PDF Editor for Students & Teachers - Free Online',
                'description' => 'Edit PDF assignments, annotate textbooks, add notes to PDF online. Free for students and teachers.',
                'heading' => 'PDF Editor for Education',
                'content' => 'Perfect for annotating study materials and grading assignments.',
            ],
            'business' => [
                'title' => 'PDF Editor for Business - Edit Business Documents Online',
                'description' => 'Edit, sign, and annotate business PDF documents online. Free professional PDF editor.',
                'heading' => 'PDF Editor for Business',
                'content' => 'Manage business documents efficiently with our free PDF editor.',
            ],
            'healthcare' => [
                'title' => 'PDF Editor for Healthcare Professionals - Free',
                'description' => 'Edit medical PDF forms and documents online. Add signatures and annotations to healthcare documents.',
                'heading' => 'PDF Editor for Healthcare',
                'content' => 'Edit healthcare forms and medical documents with ease.',
            ],
        ];
    }
}
