<?php

namespace Tests\Feature;

use App\Models\PdfSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PdfUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    /** @test */
    public function homepage_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Edit PDF Online');
    }

    /** @test */
    public function editor_page_loads_successfully(): void
    {
        $response = $this->get('/editor');
        $response->assertStatus(200);
        $response->assertSee('Upload your PDF');
    }

    /** @test */
    public function seo_landing_page_loads(): void
    {
        // Seed a page first
        \App\Models\SeoPage::create([
            'page_name' => 'Edit PDF Online',
            'slug' => 'edit-pdf-online',
            'meta_title' => 'Edit PDF Online Free',
            'meta_description' => 'Edit PDF online free.',
            'is_active' => true,
        ]);

        $response = $this->get('/edit-pdf-online');
        $response->assertStatus(200);
        $response->assertSee('Edit PDF Online');
    }

    /** @test */
    public function sitemap_returns_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
    }

    /** @test */
    public function robots_txt_is_correct(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertStatus(200);
        $response->assertSee('User-agent: *');
        $response->assertSee('Sitemap:');
    }

    /** @test */
    public function blog_index_loads(): void
    {
        $response = $this->get('/blog');
        $response->assertStatus(200);
        $response->assertSee('PDF Editing Blog');
    }

    /** @test */
    public function pdf_download_with_invalid_token_returns_404(): void
    {
        $response = $this->get('/pdf/download/invalid_token_here');
        $response->assertStatus(404);
    }

    /** @test */
    public function expired_sessions_are_cleaned_up(): void
    {
        PdfSession::create([
            'session_uuid' => \Illuminate\Support\Str::uuid(),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'expires_at' => now()->subHours(25),
        ]);

        $this->artisan('pdf:cleanup-sessions')->assertSuccessful();
        $this->assertEquals(0, PdfSession::count());
    }
}
