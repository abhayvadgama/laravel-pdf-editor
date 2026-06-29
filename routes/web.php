<?php

use App\Http\Controllers\PdfController;
use App\Http\Controllers\SeoPageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Main editor
Route::get('/', [\App\Livewire\LandingPage::class, '__invoke'])->name('home');
Route::get('/editor', [PdfController::class, 'editor'])->name('editor');

// PDF API routes
Route::prefix('pdf')->name('pdf.')->group(function () {
    Route::get('/serve/{id}/{token}', [PdfController::class, 'serve'])->name('serve');
    Route::get('/download/{token}', [PdfController::class, 'download'])->name('download');
    Route::get('/download/original/{id}/{token}', [PdfController::class, 'downloadOriginal'])->name('download.original');
    Route::post('/save-blob', [PdfController::class, 'saveBlob'])->name('save.blob')->middleware('throttle:30,1');
});

// SEO Landing Pages
$seoPages = [
    'edit-pdf-online',
    'add-text-to-pdf',
    'highlight-pdf-online',
    'sign-pdf-online',
    'annotate-pdf-online',
    'draw-on-pdf',
    'free-pdf-editor',
    'online-pdf-editor',
    'pdf-editor-for-students',
    'pdf-editor-for-lawyers',
    'pdf-editor-for-teachers',
    'pdf-editor-for-businesses',
    'pdf-editor-for-freelancers',
];

foreach ($seoPages as $slug) {
    Route::get("/{$slug}", [SeoPageController::class, 'show'])
        ->defaults('slug', $slug)
        ->name("seo.{$slug}");
}

// Programmatic SEO routes
Route::get('/tools/{tool}', [SeoPageController::class, 'tool'])->name('seo.tool');
Route::get('/features/{feature}', [SeoPageController::class, 'feature'])->name('seo.feature');
Route::get('/solutions/{industry}', [SeoPageController::class, 'solution'])->name('seo.solution');

// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/category/{slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

// SEO Technical
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
