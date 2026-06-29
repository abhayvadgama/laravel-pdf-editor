<?php

namespace App\Livewire;

use App\Services\PdfEditorService;
use App\Services\PdfVersionService;
use App\Services\PdfDownloadService;
use App\Repositories\Contracts\PdfRepositoryInterface;
use Livewire\Attributes\On;
use Livewire\Component;

class PdfEditor extends Component
{
    public ?int $pdfId = null;
    public string $activeTool = 'select';
    public bool $isSaving = false;
    public bool $saved = false;
    public ?string $downloadUrl = null;
    public ?string $error = null;

    public function mount(?int $pdfId = null): void
    {
        $this->pdfId = $pdfId;
    }

    #[On('pdf-uploaded')]
    public function onPdfUploaded(int $pdfId): void
    {
        $this->pdfId = $pdfId;
        $this->dispatch('load-editor-state', pdfId: $pdfId);
    }

    public function setActiveTool(string $tool): void
    {
        $this->activeTool = $tool;
        $this->dispatch('tool-changed', tool: $tool);
    }

    public function autosave(array $editorJson): void
    {
        if (!$this->pdfId) return;

        try {
            app(PdfEditorService::class)->autosave($this->pdfId, $editorJson);
        } catch (\Exception $e) {
            logger()->warning('Autosave failed', ['pdf_id' => $this->pdfId, 'error' => $e->getMessage()]);
        }
    }

    public function savePdf(array $editorJson): void
    {
        if (!$this->pdfId) return;

        $this->isSaving = true;
        $this->error = null;

        try {
            $pdf = app(PdfRepositoryInterface::class)->findById($this->pdfId);

            if (!$pdf) {
                throw new \RuntimeException('PDF not found.');
            }

            // Save editor state
            app(PdfEditorService::class)->autosave($this->pdfId, $editorJson);

            // The actual PDF generation happens client-side via PDF-lib,
            // the result is posted back via savePdfBlob
            $this->dispatch('generate-pdf-blob');

        } catch (\Exception $e) {
            $this->error = 'Save failed. Please try again.';
            logger()->error('PDF save error', ['error' => $e->getMessage()]);
        } finally {
            $this->isSaving = false;
        }
    }

    public function savePdfBlob(string $base64Pdf): void
    {
        if (!$this->pdfId) return;

        $this->isSaving = true;

        try {
            $pdf = app(PdfRepositoryInterface::class)->findById($this->pdfId);
            $pdfContent = base64_decode($base64Pdf);

            $version = app(PdfVersionService::class)->createVersion($pdf, $pdfContent);

            $this->downloadUrl = app(PdfDownloadService::class)->getDownloadUrl($version);
            $this->saved = true;

            $this->dispatch('pdf-saved', downloadUrl: $this->downloadUrl);

        } catch (\Exception $e) {
            $this->error = 'Failed to save PDF. Please try again.';
            logger()->error('PDF blob save error', ['error' => $e->getMessage()]);
        } finally {
            $this->isSaving = false;
        }
    }

    public function getEditorState(): void
    {
        if (!$this->pdfId) return;

        $state = app(PdfEditorService::class)->getEditorState($this->pdfId);
        if ($state) {
            $this->dispatch('restore-editor-state', state: $state);
        }
    }

    public function render()
    {
        return view('livewire.pdf-editor');
    }
}
