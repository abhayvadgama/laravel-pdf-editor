<?php

namespace App\Services;

use App\Models\Pdf;
use App\Models\PdfVersion;
use App\Repositories\Contracts\PdfVersionRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class PdfVersionService
{
    private const VERSIONS_PATH = 'private/pdfs/versions';

    public function __construct(
        private readonly PdfVersionRepositoryInterface $versionRepository
    ) {}

    public function createVersion(Pdf $pdf, string $mergedPdfContent): PdfVersion
    {
        $versionNumber = $this->versionRepository->getNextVersionNumber($pdf->id);
        $fileName = "v{$versionNumber}_{$pdf->stored_name}";
        $storagePath = self::VERSIONS_PATH . '/' . $fileName;

        Storage::put($storagePath, $mergedPdfContent);

        return $this->versionRepository->create([
            'pdf_id' => $pdf->id,
            'version_number' => $versionNumber,
            'storage_path' => $storagePath,
            'file_size' => strlen($mergedPdfContent),
        ]);
    }

    public function getVersions(int $pdfId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->versionRepository->getVersionsForPdf($pdfId);
    }

    public function findByToken(string $token): ?PdfVersion
    {
        return $this->versionRepository->findByToken($token);
    }
}
