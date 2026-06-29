<?php

namespace App\Livewire;

use App\Services\BlogService;
use App\Services\SeoService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('PDF Editor Online — Free, Fast & Private')]
#[Layout('layouts.landing')]

class LandingPage extends Component
{
    public array $meta = [];
    public array $recentBlogs = [];
    public array $faqs = [];
    public array $schemas = [];

    public function mount(): void
    {
        $seoService = app(SeoService::class);
        $this->meta = $seoService->getPageMeta('home');
        $this->faqs = $this->getDefaultFaqs();
        $this->recentBlogs = app(BlogService::class)->getRecent(3)->toArray();

        $this->schemas = [
            $seoService->buildSoftwareApplicationSchema(),
            $seoService->buildOrganizationSchema(),
            $seoService->buildFaqSchema($this->faqs),
            $seoService->buildHowToSchema('How to Edit PDF Online', [
                ['name' => 'Upload your PDF', 'text' => 'Click the upload button and select your PDF file (up to 10MB).'],
                ['name' => 'Choose editing tool', 'text' => 'Select from text, highlight, draw, shape, or signature tools.'],
                ['name' => 'Edit your PDF', 'text' => 'Apply your edits directly in the browser. Changes are saved automatically.'],
                ['name' => 'Download edited PDF', 'text' => 'Click Save & Download to get your edited PDF file.'],
            ]),
        ];
    }

    private function getDefaultFaqs(): array
    {
        return [
            ['question' => 'Is PDF Editor Online free to use?', 'answer' => 'Yes, PDF Editor Online is completely free. No registration or subscription required. Upload your PDF and start editing immediately.'],
            ['question' => 'Is my PDF secure?', 'answer' => 'Your PDF is processed securely in your browser. Files are automatically deleted from our servers after 24 hours.'],
            ['question' => 'What PDF tools are available?', 'answer' => 'You can add text, highlight areas, draw freehand, add shapes (rectangle, circle, arrow), insert signatures, and annotate your PDF.'],
            ['question' => 'What is the maximum file size?', 'answer' => 'You can upload PDF files up to 10MB in size.'],
            ['question' => 'Do I need to install any software?', 'answer' => 'No installation required. PDF Editor Online works entirely in your web browser on any device.'],
            ['question' => 'Can I edit PDF on mobile?', 'answer' => 'Yes, PDF Editor Online works on mobile devices including iPhone, Android, and tablets.'],
            ['question' => 'How do I save my edited PDF?', 'answer' => 'Click the "Save PDF" button in the toolbar. Your edits will be merged into the PDF and a download link will appear.'],
            ['question' => 'Will my edits be saved if I close the browser?', 'answer' => 'Yes, your editing progress is automatically saved every 30 seconds and restored when you return within 24 hours.'],
        ];
    }

    public function render()
    {
        return view('livewire.landing-page');
    }
}
