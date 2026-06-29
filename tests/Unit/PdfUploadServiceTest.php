<?php

namespace Tests\Unit;

use App\Services\PdfUploadService;
use App\Repositories\Contracts\PdfRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Mockery;
use Tests\TestCase;

class PdfUploadServiceTest extends TestCase
{
    /** @test */
    public function it_rejects_files_over_10mb(): void
    {
        $repo = Mockery::mock(PdfRepositoryInterface::class);
        $service = new PdfUploadService($repo);

        $file = UploadedFile::fake()->create('large.pdf', 11000, 'application/pdf');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('File size exceeds 10MB limit.');

        $session = new \App\Models\PdfSession(['id' => 1]);
        $service->upload($file, $session);
    }

    /** @test */
    public function it_rejects_non_pdf_files(): void
    {
        $repo = Mockery::mock(PdfRepositoryInterface::class);
        $service = new PdfUploadService($repo);

        $file = UploadedFile::fake()->create('document.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Only PDF files are allowed.');

        $session = new \App\Models\PdfSession(['id' => 1]);
        $service->upload($file, $session);
    }
}
