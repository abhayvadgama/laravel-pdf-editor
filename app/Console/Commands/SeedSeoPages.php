<?php

namespace App\Console\Commands;

use App\Repositories\SeoRepository;
use Illuminate\Console\Command;

class SeedSeoPages extends Command
{
    protected $signature = 'pdf:seed-seo';
    protected $description = 'Seed SEO landing pages with optimized content';

    public function handle(SeoRepository $repo): int
    {
        $this->info('Seeding SEO pages...');

        $pages = $this->getSeoPages();

        foreach ($pages as $page) {
            $repo->upsert($page['slug'], $page);
            $this->line("  ✓ {$page['slug']}");
        }

        $this->info('SEO pages seeded successfully.');
        return Command::SUCCESS;
    }

    private function getSeoPages(): array
    {
        return [
            [
                'page_name' => 'Edit PDF Online',
                'slug' => 'edit-pdf-online',
                'meta_title' => 'Edit PDF Online Free - No Registration | PDF Editor Online',
                'meta_description' => 'Edit PDF online free. Add text, highlight, draw and sign PDFs in your browser. No registration, no software download required.',
                'meta_keywords' => 'edit pdf online, pdf editor online, edit pdf free, online pdf editor',
                'faq_json' => [
                    ['question' => 'How do I edit a PDF online for free?', 'answer' => 'Upload your PDF to PDF Editor Online, use our editing tools to add text, highlights, drawings, or signatures, then click Save & Download.'],
                    ['question' => 'Can I edit PDF without downloading software?', 'answer' => 'Yes! PDF Editor Online works entirely in your browser. No software download or installation required.'],
                    ['question' => 'Is it safe to edit PDF online?', 'answer' => 'Your files are processed securely and automatically deleted after 24 hours. We never share your documents.'],
                ],
                'content' => '<p>Edit PDF files online with our powerful browser-based PDF editor. Whether you need to add text, highlight sections, draw annotations, insert shapes, or add your digital signature, PDF Editor Online has every tool you need — completely free.</p><p>Unlike desktop PDF editors, there\'s nothing to download or install. Simply upload your PDF, make your edits, and download the updated file. It works on Windows, Mac, Linux, iPhone, and Android.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Add Text to PDF',
                'slug' => 'add-text-to-pdf',
                'meta_title' => 'Add Text to PDF Online Free - Type on PDF | PDF Editor Online',
                'meta_description' => 'Add text to PDF online free. Type anywhere on your PDF, change font, size, and color. No registration needed. Works in any browser.',
                'meta_keywords' => 'add text to pdf, type on pdf, pdf text editor, edit text in pdf',
                'faq_json' => [
                    ['question' => 'How do I add text to a PDF?', 'answer' => 'Upload your PDF, select the Text tool from the toolbar, click anywhere on the PDF to place your text, then type your content.'],
                    ['question' => 'Can I change the font when adding text to PDF?', 'answer' => 'Yes, you can choose from multiple fonts including Arial, Times New Roman, Courier New, Georgia, and Verdana. You can also set the font size and color.'],
                ],
                'content' => '<p>Need to add text to a PDF file? Our free online PDF text editor lets you type anywhere on any PDF document. Add custom text, change fonts, adjust sizes, pick colors, and apply bold, italic, or underline formatting.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Highlight PDF Online',
                'slug' => 'highlight-pdf-online',
                'meta_title' => 'Highlight PDF Online Free - PDF Highlighter Tool',
                'meta_description' => 'Highlight PDF text online for free. Multiple highlight colors, adjustable opacity. No download needed. Works in browser.',
                'meta_keywords' => 'highlight pdf online, pdf highlighter, highlight text pdf, mark pdf',
                'faq_json' => [
                    ['question' => 'How do I highlight text in a PDF online?', 'answer' => 'Upload your PDF, select the Highlight tool, choose your highlight color, then click and drag over the area you want to highlight.'],
                    ['question' => 'What highlight colors are available?', 'answer' => 'We offer yellow, red, green, blue, pink, purple, and more highlight colors. You can also adjust the opacity of each highlight.'],
                ],
                'content' => '<p>Highlight important sections in PDF files directly in your browser. Our PDF highlighter tool supports multiple colors and adjustable opacity, so you can mark up your documents exactly the way you want.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Sign PDF Online',
                'slug' => 'sign-pdf-online',
                'meta_title' => 'Sign PDF Online Free - Electronic Signature | PDF Editor Online',
                'meta_description' => 'Sign PDF online free. Draw your signature and add it to PDF documents. Electronic signature tool, no registration required.',
                'meta_keywords' => 'sign pdf online, pdf signature, electronic signature pdf, esign pdf free',
                'faq_json' => [
                    ['question' => 'How do I sign a PDF online?', 'answer' => 'Upload your PDF, select the Signature tool, draw your signature on the signature pad, then click Insert to place it on your PDF.'],
                    ['question' => 'Is an electronic PDF signature legally valid?', 'answer' => 'Electronic signatures are legally recognized in most countries. For official documents, check the specific requirements in your jurisdiction.'],
                ],
                'content' => '<p>Sign PDF documents online without printing, signing by hand, and scanning. Draw your electronic signature using your mouse or touchscreen, then place it anywhere on your PDF document.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Annotate PDF Online',
                'slug' => 'annotate-pdf-online',
                'meta_title' => 'Annotate PDF Online Free - PDF Annotation Tool',
                'meta_description' => 'Annotate PDF files online free. Add comments, highlights, drawings, shapes and text to PDF. Browser-based PDF annotator.',
                'meta_keywords' => 'annotate pdf online, pdf annotator, pdf annotation tool, pdf markup',
                'faq_json' => [
                    ['question' => 'What annotation tools are available for PDF?', 'answer' => 'Our PDF annotator includes text, highlights, freehand drawing, shapes (rectangle, circle, arrow, line), and digital signatures.'],
                ],
                'content' => '<p>Annotate PDF files online with our complete set of annotation tools. Add text comments, highlights, freehand drawings, geometric shapes, and digital signatures — all without installing any software.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Draw on PDF',
                'slug' => 'draw-on-pdf',
                'meta_title' => 'Draw on PDF Online Free - PDF Drawing Tool',
                'meta_description' => 'Draw on PDF online free. Freehand drawing, pencil tool, adjustable brush size and colors. No download required.',
                'meta_keywords' => 'draw on pdf, pdf drawing tool, pdf sketch, freehand pdf annotation',
                'faq_json' => [
                    ['question' => 'How do I draw on a PDF?', 'answer' => 'Upload your PDF, select the Draw tool, choose your color and brush size, then draw freely on the PDF using your mouse or touchscreen.'],
                ],
                'content' => '<p>Draw freehand annotations directly on your PDF files online. Use the pencil tool to sketch, circle important areas, cross out text, or add any freehand markup. Works perfectly on both desktop and touch devices.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Free PDF Editor',
                'slug' => 'free-pdf-editor',
                'meta_title' => 'Free PDF Editor Online - Edit PDF Files Free | PDF Editor Online',
                'meta_description' => 'Free PDF editor online. Edit, annotate, sign and modify PDF files free. No subscription, no registration, no watermark.',
                'meta_keywords' => 'free pdf editor, pdf editor free, edit pdf free online, no watermark pdf editor',
                'faq_json' => [
                    ['question' => 'Is this PDF editor really free?', 'answer' => 'Yes, PDF Editor Online is 100% free. No hidden fees, no subscription plans, no watermarks added to your documents.'],
                    ['question' => 'Does the free PDF editor add watermarks?', 'answer' => 'No! We never add watermarks to your PDF files. Your document is downloaded exactly as you edited it.'],
                ],
                'content' => '<p>Looking for a truly free PDF editor? PDF Editor Online gives you professional PDF editing tools at no cost — no registration, no subscription, and absolutely no watermarks on your downloaded files.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'Online PDF Editor',
                'slug' => 'online-pdf-editor',
                'meta_title' => 'Online PDF Editor - Edit PDF Files in Browser | PDF Editor Online',
                'meta_description' => 'Online PDF editor. Edit PDF files directly in your browser. Add text, highlight, draw, sign PDFs online. Free, fast, secure.',
                'meta_keywords' => 'online pdf editor, browser pdf editor, web pdf editor, edit pdf browser',
                'faq_json' => [
                    ['question' => 'What can I do with the online PDF editor?', 'answer' => 'Add text, highlight sections, draw freehand, insert shapes, add signatures, and annotate PDF files — all online in your browser.'],
                ],
                'content' => '<p>Our online PDF editor runs entirely in your web browser — no download, no installation, no accounts needed. Works on any device including Windows, Mac, Linux, iPhone, and Android tablets.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'PDF Editor for Students',
                'slug' => 'pdf-editor-for-students',
                'meta_title' => 'PDF Editor for Students Free - Annotate Textbooks Online',
                'meta_description' => 'Free PDF editor for students. Annotate PDF textbooks, highlight notes, add text to assignments. No registration needed.',
                'meta_keywords' => 'pdf editor for students, annotate pdf textbook, student pdf editor, pdf notes',
                'faq_json' => [
                    ['question' => 'Can students use this PDF editor for free?', 'answer' => 'Yes! PDF Editor Online is completely free for students. No subscription or registration required.'],
                    ['question' => 'How can students annotate PDF textbooks?', 'answer' => 'Upload your PDF textbook, use the highlight tool to mark important passages, add text notes, and draw diagrams.'],
                ],
                'content' => '<p>PDF Editor Online is the perfect tool for students. Highlight your textbook PDFs, add study notes, annotate lecture slides, and mark up assignments — all for free, in your browser.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'PDF Editor for Lawyers',
                'slug' => 'pdf-editor-for-lawyers',
                'meta_title' => 'PDF Editor for Lawyers - Annotate Legal Documents Free',
                'meta_description' => 'Free PDF editor for lawyers. Annotate contracts, sign documents, highlight clauses. Secure browser-based PDF editor for legal professionals.',
                'meta_keywords' => 'pdf editor for lawyers, legal pdf editor, annotate contracts pdf, sign legal pdf',
                'faq_json' => [
                    ['question' => 'Is this PDF editor suitable for legal documents?', 'answer' => 'Yes. Lawyers use PDF Editor Online to annotate contracts, highlight important clauses, add signature fields, and review legal documents.'],
                ],
                'content' => '<p>Legal professionals rely on PDF Editor Online to review contracts, annotate agreements, add signature fields, and mark up legal documents. Files are processed securely and automatically deleted after 24 hours.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'PDF Editor for Teachers',
                'slug' => 'pdf-editor-for-teachers',
                'meta_title' => 'PDF Editor for Teachers Free - Grade Assignments Online',
                'meta_description' => 'Free PDF editor for teachers. Grade PDF assignments, add feedback, annotate student work online. No registration required.',
                'meta_keywords' => 'pdf editor for teachers, grade pdf assignments, teacher pdf annotator, annotate student pdf',
                'faq_json' => [
                    ['question' => 'How can teachers use this PDF editor?', 'answer' => 'Teachers can upload student assignments as PDFs, add text comments and corrections, highlight good work, and draw attention to areas needing improvement.'],
                ],
                'content' => '<p>Teachers love PDF Editor Online for grading assignments, adding feedback to student work, creating annotated handouts, and marking up lesson plans — completely free and without software installation.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'PDF Editor for Businesses',
                'slug' => 'pdf-editor-for-businesses',
                'meta_title' => 'PDF Editor for Business - Edit Business Documents Online Free',
                'meta_description' => 'Free PDF editor for businesses. Edit, annotate, sign business PDFs online. No subscription, works in browser.',
                'meta_keywords' => 'pdf editor for business, business pdf editor, edit business pdf, sign business documents',
                'faq_json' => [
                    ['question' => 'Can businesses use this PDF editor for contracts?', 'answer' => 'Yes. Businesses use PDF Editor Online to review contracts, add signatures, highlight key terms, and annotate business proposals.'],
                ],
                'content' => '<p>Streamline your business document workflow with PDF Editor Online. Review proposals, sign contracts, annotate reports, and collaborate on PDF documents — no subscription needed.</p>',
                'is_active' => true,
            ],
            [
                'page_name' => 'PDF Editor for Freelancers',
                'slug' => 'pdf-editor-for-freelancers',
                'meta_title' => 'PDF Editor for Freelancers Free - Sign Contracts Online',
                'meta_description' => 'Free PDF editor for freelancers. Sign client contracts, annotate project briefs, edit PDF proposals online. No subscription.',
                'meta_keywords' => 'pdf editor for freelancers, sign freelance contract pdf, freelancer pdf editor',
                'faq_json' => [
                    ['question' => 'How do freelancers use this PDF editor?', 'answer' => 'Freelancers use PDF Editor Online to sign client contracts, annotate project briefs, add invoices notes, and review proposals — all for free.'],
                ],
                'content' => '<p>Freelancers can sign client contracts, review project briefs, annotate proposals, and fill in PDF forms — all in their browser with no subscription required.</p>',
                'is_active' => true,
            ],
        ];
    }
}
