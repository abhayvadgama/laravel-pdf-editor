<?php

namespace App\Livewire;

use App\Models\Pdf;
use App\Repositories\Contracts\PdfRepositoryInterface;
use App\Services\PdfUploadService;
use Livewire\Attributes\On;
use Livewire\Component;

class PdfViewer extends Component
{
    public ?int $pdfId = null;
    public ?string $pdfUrl = null;
    public int $currentPage = 1;
    public int $totalPages = 0;
    public float $zoom = 1.0;
    public int $rotation = 0;
    public bool $showThumbnails = true;
    public bool $fullscreen = false;
    public ?string $sessionUuid = null;

    public function mount(?int $pdfId = null): void
    {
        if ($pdfId) {
            $this->loadPdf($pdfId);
        }
    }

    #[On('pdf-uploaded')]
    public function onPdfUploaded(int $pdfId, string $sessionUuid): void
    {
        $this->sessionUuid = $sessionUuid;
        $this->loadPdf($pdfId);
    }

    public function loadPdf(int $pdfId): void
    {
        $pdf = app(PdfRepositoryInterface::class)->findById($pdfId);

        if (!$pdf) {
            return;
        }

        $this->pdfId = $pdf->id;
        $this->pdfUrl = route('pdf.serve', [
            'id' => $pdf->id,
            'token' => $this->generateToken($pdf),
        ]);
        $this->totalPages = $pdf->page_count;
        $this->dispatch('pdf-ready', pdfId: $pdfId, pdfUrl: $this->pdfUrl);
    }

    public function setPage(int $page): void
    {
        if ($page >= 1 && $page <= $this->totalPages) {
            $this->currentPage = $page;
            $this->dispatch('page-changed', page: $page);
        }
    }

    public function setZoom(float $zoom): void
    {
        $this->zoom = max(0.25, min(4.0, $zoom));
        $this->dispatch('zoom-changed', zoom: $this->zoom);
    }

    public function rotate(): void
    {
        $this->rotation = ($this->rotation + 90) % 360;
        $this->dispatch('rotation-changed', rotation: $this->rotation);
    }

    public function toggleThumbnails(): void
    {
        $this->showThumbnails = !$this->showThumbnails;
    }

    public function updatePageCount(int $count): void
    {
        if ($this->pdfId) {
            app(PdfRepositoryInterface::class)->updatePageCount($this->pdfId, $count);
            $this->totalPages = $count;
        }
    }

    private function generateToken(Pdf $pdf): string
    {
        return hash_hmac('sha256', $pdf->stored_name . $pdf->session_id, config('app.key'));
    }

    public function render()
    {
        return view('livewire.pdf-viewer');
    }
}
