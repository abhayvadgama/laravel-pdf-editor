<?php

namespace App\Livewire;

use App\Services\PdfUploadService;
use App\Services\SessionService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class PdfUpload extends Component
{
    use WithFileUploads;

    public $pdf = null;
    public bool $uploading = false;
    public bool $uploaded = false;
    public ?string $error = null;
    public ?int $pdfId = null;
    public ?string $sessionUuid = null;

    public function mount(): void
    {
        $this->sessionUuid = request()->cookie('pdf_session_uuid');
    }

    public function updatedPdf(): void
    {
        $this->error = null;
        $this->upload();
    }

    public function upload(): void
    {
        $this->validate([
            'pdf' => 'required|file|mimes:pdf|max:10240',
        ], [
            'pdf.max' => 'File size must not exceed 10MB.',
            'pdf.mimes' => 'Only PDF files are allowed.',
        ]);

        $this->uploading = true;

        try {
            $sessionService = app(SessionService::class);
            $session = $sessionService->getOrCreate(request());

            cookie()->queue('pdf_session_uuid', $session->session_uuid, 60 * 24);

            $uploadService = app(PdfUploadService::class);
            $pdfModel = $uploadService->upload($this->pdf->getRealPath()
                ? $this->pdf
                : throw new \RuntimeException('File not found'), $session);

            $this->pdfId = $pdfModel->id;
            $this->sessionUuid = $session->session_uuid;
            $this->uploaded = true;

            $this->dispatch('pdf-uploaded', pdfId: $pdfModel->id, sessionUuid: $session->session_uuid);

        } catch (\InvalidArgumentException $e) {
            $this->error = $e->getMessage();
        } catch (\Exception $e) {
            $this->error = 'Upload failed. Please try again.';
            logger()->error('PDF upload error', ['error' => $e->getMessage()]);
        } finally {
            $this->uploading = false;
        }
    }

    public function render()
    {
        return view('livewire.pdf-upload');
    }
}
