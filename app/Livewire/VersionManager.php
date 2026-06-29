<?php

namespace App\Livewire;

use App\Services\PdfVersionService;
use App\Services\PdfDownloadService;
use Livewire\Attributes\On;
use Livewire\Component;

class VersionManager extends Component
{
    public ?int $pdfId = null;
    public array $versions = [];
    public bool $showPanel = false;

    #[On('pdf-uploaded')]
    public function onPdfUploaded(int $pdfId): void
    {
        $this->pdfId = $pdfId;
        $this->loadVersions();
    }

    #[On('pdf-saved')]
    public function onPdfSaved(): void
    {
        $this->loadVersions();
    }

    public function loadVersions(): void
    {
        if (!$this->pdfId) return;

        $versions = app(PdfVersionService::class)->getVersions($this->pdfId);
        $downloadService = app(PdfDownloadService::class);

        $this->versions = $versions->map(fn ($v) => [
            'id' => $v->id,
            'version_number' => $v->version_number,
            'created_at' => $v->created_at->diffForHumans(),
            'file_size' => $this->formatBytes($v->file_size),
            'download_url' => $downloadService->getDownloadUrl($v),
        ])->toArray();
    }

    public function togglePanel(): void
    {
        $this->showPanel = !$this->showPanel;
        if ($this->showPanel) {
            $this->loadVersions();
        }
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        return round($bytes / 1024, 2) . ' KB';
    }

    public function render()
    {
        return view('livewire.version-manager');
    }
}
