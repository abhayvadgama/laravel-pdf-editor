<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $guidesCategory = BlogCategory::where('slug', 'pdf-editing-guides')->first();
        $howtoCategory = BlogCategory::where('slug', 'how-to')->first();

        $articles = [
            [
                'category_id' => $guidesCategory->id,
                'title' => 'How to Edit PDF Online: Complete Guide 2024',
                'slug' => 'how-to-edit-pdf-online',
                'excerpt' => 'Learn how to edit PDF files online for free using our browser-based PDF editor. No software installation required.',
                'meta_title' => 'How to Edit PDF Online Free in 2024 - Complete Guide',
                'meta_description' => 'Step-by-step guide on how to edit PDF online for free. Add text, highlight, draw, and sign PDFs in your browser without installing software.',
                'content' => $this->getEditPdfContent(),
                'faq_json' => [
                    ['question' => 'Can I edit a PDF file online for free?', 'answer' => 'Yes! PDF Editor Online lets you edit PDF files completely free in your browser. No registration or software download needed.'],
                    ['question' => 'What types of edits can I make to a PDF online?', 'answer' => 'You can add text, highlight sections, draw freehand, insert shapes, add signatures, and annotate PDF files.'],
                    ['question' => 'Is it safe to edit PDF files online?', 'answer' => 'Yes, your files are processed securely and automatically deleted from our servers after 24 hours.'],
                ],
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $howtoCategory->id,
                'title' => 'How to Add Text to PDF Online - Step by Step',
                'slug' => 'how-to-add-text-to-pdf',
                'excerpt' => 'Need to type text on a PDF? Learn how to add text to PDF files online for free using our easy browser-based tool.',
                'meta_title' => 'How to Add Text to PDF Online Free - Step by Step Guide',
                'meta_description' => 'Learn how to add and type text on PDF files online for free. Change fonts, sizes, and colors. No software needed.',
                'content' => $this->getAddTextContent(),
                'faq_json' => [
                    ['question' => 'How do I add text to a PDF without Adobe?', 'answer' => 'Use PDF Editor Online — a free browser-based tool that lets you add text to PDF without Adobe Acrobat or any paid software.'],
                ],
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'category_id' => $howtoCategory->id,
                'title' => 'How to Sign PDF Online Free - Electronic Signature Guide',
                'slug' => 'how-to-sign-pdf-online',
                'excerpt' => 'Learn how to electronically sign PDF documents online for free. Draw, type, or upload your signature.',
                'meta_title' => 'How to Sign PDF Online Free - E-Signature Guide 2024',
                'meta_description' => 'Step-by-step guide on how to sign PDF files electronically online for free. No installation required. Works on all devices.',
                'content' => $this->getSignPdfContent(),
                'faq_json' => [
                    ['question' => 'Is signing a PDF online legally binding?', 'answer' => 'Electronic signatures are legally recognized in most countries under laws like eIDAS (EU) and ESIGN (US). For legally binding contracts, check your local regulations.'],
                ],
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'category_id' => $guidesCategory->id,
                'title' => 'How to Highlight PDF Files Online - Color Annotation Guide',
                'slug' => 'how-to-highlight-pdf-files',
                'excerpt' => 'Highlight important text and sections in PDF files online. Learn to use color highlighting, adjust opacity, and save highlighted PDFs.',
                'meta_title' => 'How to Highlight PDF Files Online Free - Complete Guide',
                'meta_description' => 'Learn how to highlight text and sections in PDF files online free. Multiple colors, adjustable opacity. Works in browser.',
                'content' => $this->getHighlightPdfContent(),
                'faq_json' => [
                    ['question' => 'How do I highlight a PDF without Adobe?', 'answer' => 'Use PDF Editor Online — a free browser-based PDF highlighter that works without Adobe Acrobat or any software installation.'],
                ],
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'category_id' => $guidesCategory->id,
                'title' => '5 Best Free PDF Editors Online in 2024 (No Watermark)',
                'slug' => 'best-free-pdf-editors',
                'excerpt' => 'Comparing the best free online PDF editors in 2024. Find out which tools add watermarks, which require registration, and which are truly free.',
                'meta_title' => 'Best Free PDF Editor Online 2024 - No Watermark Comparison',
                'meta_description' => 'Comparison of the 5 best free online PDF editors in 2024. We test which ones add watermarks, require signup, and actually work.',
                'content' => $this->getBestEditorsContent(),
                'faq_json' => [
                    ['question' => 'Which free PDF editor doesn\'t add watermarks?', 'answer' => 'PDF Editor Online is a truly free PDF editor that never adds watermarks to your documents. No registration or subscription required.'],
                    ['question' => 'Is there a free PDF editor that works without signing up?', 'answer' => 'Yes, PDF Editor Online works without any registration. Just upload your PDF and start editing immediately.'],
                ],
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ],
        ];

        foreach ($articles as $article) {
            Blog::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }

    private function getEditPdfContent(): string
    {
        return '<h2 id="introduction">Introduction</h2>
<p>Editing PDF files used to require expensive software like Adobe Acrobat. Today, you can edit PDF files online for free using your web browser — no download, no installation, no subscription required.</p>
<p>In this guide, we\'ll show you exactly how to edit PDF files online using PDF Editor Online, a powerful browser-based tool.</p>

<h2 id="how-to-edit">How to Edit a PDF Online (Step by Step)</h2>
<h3 id="step1">Step 1: Upload Your PDF</h3>
<p>Go to <a href="/editor">PDF Editor Online</a> and click the "Upload PDF" button or drag and drop your PDF file onto the upload area. Your file must be in PDF format and under 10MB.</p>

<h3 id="step2">Step 2: Choose Your Editing Tool</h3>
<p>Once your PDF loads, the editing toolbar appears at the bottom. Select the tool you need:</p>
<ul>
<li><strong>Text Tool</strong> — Click anywhere to add typed text</li>
<li><strong>Highlight Tool</strong> — Highlight important sections with color</li>
<li><strong>Draw Tool</strong> — Draw freehand annotations</li>
<li><strong>Shape Tool</strong> — Add rectangles, circles, and arrows</li>
<li><strong>Signature Tool</strong> — Draw and place your signature</li>
</ul>

<h3 id="step3">Step 3: Apply Your Edits</h3>
<p>Click or drag on the PDF to apply your chosen edits. Your changes are saved automatically every 30 seconds, so you\'ll never lose your work.</p>

<h3 id="step4">Step 4: Save and Download</h3>
<p>Click the "Save PDF" button in the top toolbar. Your edits are merged into the PDF and a download link appears immediately. No email required.</p>';
    }

    private function getAddTextContent(): string
    {
        return '<h2>How to Add Text to a PDF Online</h2>
<p>Adding text to a PDF file is one of the most common PDF editing tasks. Whether you need to fill in a form, add a note, or insert your name on a document, PDF Editor Online makes it simple.</p>

<h3>Steps to Add Text to PDF</h3>
<ol>
<li><strong>Upload your PDF</strong> — Click the upload button on <a href="/editor">PDF Editor Online</a></li>
<li><strong>Select the Text Tool</strong> — Click the "T" (Text) button in the toolbar</li>
<li><strong>Click where you want text</strong> — A text box appears at your click location</li>
<li><strong>Type your text</strong> — Enter your text content</li>
<li><strong>Format your text</strong> — Change font, size, color using the options panel</li>
<li><strong>Save your PDF</strong> — Click "Save PDF" to download your edited file</li>
</ol>

<h3>Text Formatting Options</h3>
<p>When adding text to PDF, you have complete control over formatting:</p>
<ul>
<li><strong>Font Family</strong> — Arial, Times New Roman, Courier New, Georgia, Verdana</li>
<li><strong>Font Size</strong> — 8pt to 72pt</li>
<li><strong>Font Color</strong> — Any color using the color picker</li>
<li><strong>Bold, Italic, Underline</strong> — Standard text styling options</li>
</ul>';
    }

    private function getSignPdfContent(): string
    {
        return '<h2>How to Sign a PDF Online Free</h2>
<p>Need to sign a PDF document without printing it? PDF Editor Online lets you draw your electronic signature and place it directly on your PDF — completely free, in your browser.</p>

<h3>Steps to Sign PDF Online</h3>
<ol>
<li><strong>Upload your PDF</strong> — Go to <a href="/editor">PDF Editor Online</a> and upload your document</li>
<li><strong>Select the Signature Tool</strong> — Click the "Signature" button in the toolbar</li>
<li><strong>Draw your signature</strong> — Use your mouse or finger to draw your signature in the signature pad</li>
<li><strong>Click "Insert"</strong> — Your signature appears on the PDF</li>
<li><strong>Position your signature</strong> — Drag it to the correct location and resize if needed</li>
<li><strong>Save and download</strong> — Click "Save PDF" to get your signed document</li>
</ol>

<h3>Tips for Digital Signatures</h3>
<p>For the best signature results:</p>
<ul>
<li>Use a touchscreen device for the most natural signature</li>
<li>Take your time drawing — you can clear and redo as many times as needed</li>
<li>Once inserted, you can move and resize your signature on the PDF</li>
<li>Your signature is saved for the session and can be reused on multiple pages</li>
</ul>';
    }

    private function getHighlightPdfContent(): string
    {
        return '<h2>How to Highlight PDF Files Online</h2>
<p>Highlighting important sections of a PDF helps you study, review documents, and emphasize key information. Our free online PDF highlighter makes it simple to mark up any PDF in your browser.</p>

<h3>Steps to Highlight PDF Online</h3>
<ol>
<li><strong>Upload your PDF</strong> — Visit <a href="/editor">PDF Editor Online</a> and upload your file</li>
<li><strong>Select the Highlight Tool</strong> — Click the highlighter button in the toolbar</li>
<li><strong>Choose a color</strong> — Pick from yellow, pink, green, blue, or other highlight colors</li>
<li><strong>Set opacity</strong> — Adjust the transparency slider (50% works well for most uses)</li>
<li><strong>Draw highlights</strong> — Click and drag over the text or area to highlight</li>
<li><strong>Save your highlighted PDF</strong> — Click "Save PDF" to download</li>
</ol>

<h3>Best Practices for PDF Highlighting</h3>
<ul>
<li>Use different colors for different types of information (e.g., yellow for key facts, green for important dates)</li>
<li>Keep opacity between 40-60% so the original text remains readable</li>
<li>Use the Select tool to move or resize highlights after placing them</li>
</ul>';
    }

    private function getBestEditorsContent(): string
    {
        return '<h2>The Best Free Online PDF Editors in 2024</h2>
<p>We tested the most popular free PDF editors online to find out which ones are truly free, which add watermarks, and which require registration. Here are our top picks.</p>

<h3>1. PDF Editor Online ⭐⭐⭐⭐⭐</h3>
<p><strong>Truly free</strong> — no watermarks, no registration, no subscription required.</p>
<ul>
<li>✅ No watermarks</li>
<li>✅ No registration needed</li>
<li>✅ Add text, highlight, draw, sign</li>
<li>✅ Auto-saves your work</li>
<li>✅ Files deleted after 24 hours</li>
</ul>

<h3>What to Look for in a Free PDF Editor</h3>
<p>When choosing a free PDF editor, consider these factors:</p>
<ul>
<li><strong>No watermarks</strong> — Some "free" editors add their branding to your PDF. PDF Editor Online never adds watermarks.</li>
<li><strong>No registration</strong> — Avoid tools that require creating an account just to edit a PDF.</li>
<li><strong>Security</strong> — Make sure your files are processed securely and deleted after use.</li>
<li><strong>Feature completeness</strong> — Ensure the tool supports text, highlighting, drawing, and signing.</li>
</ul>

<h2>Conclusion</h2>
<p>For most users, <a href="/editor">PDF Editor Online</a> is the best free PDF editor available in 2024. It\'s completely free, requires no registration, adds no watermarks, and provides all the editing tools you need.</p>';
    }
}
