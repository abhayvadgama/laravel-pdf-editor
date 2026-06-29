<?php

namespace App\Services;

use App\Models\Pdf;
use App\Models\PdfSession;
use App\Repositories\Contracts\PdfRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfUploadService
{
    private const ALLOWED_MIME = ['application/pdf'];
    private const MAX_SIZE_BYTES = 10 * 1024 * 1024; // 10MB
    private const STORAGE_PATH = 'private/pdfs/originals';

    public function __construct(
        private readonly PdfRepositoryInterface $pdfRepository
    ) {}

    public function upload(UploadedFile $file, PdfSession $session): Pdf
    {
        $this->validate($file);

        $checksum = hash_file('sha256', $file->getPathname());
        $storedName = $this->generateStoredName($file);
        $storagePath = self::STORAGE_PATH . '/' . $storedName;

        Storage::put($storagePath, file_get_contents($file->getPathname()));

        return $this->pdfRepository->create([
            'session_id' => $session->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => $storedName,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'page_count' => 0,
            'storage_path' => $storagePath,
            'checksum' => $checksum,
        ]);
    }

    private function validate(UploadedFile $file): void
    {
        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException('File size exceeds 10MB limit.');
        }

        if (!in_array($file->getMimeType(), self::ALLOWED_MIME, true)) {
            throw new \InvalidArgumentException('Only PDF files are allowed.');
        }

        // Verify PDF magic bytes
        $handle = fopen($file->getPathname(), 'rb');
        $magic = fread($handle, 4);
        fclose($handle);

        if ($magic !== '%PDF') {
            throw new \InvalidArgumentException('File is not a valid PDF.');
        }
    }

    private function generateStoredName(UploadedFile $file): string
    {
        return Str::uuid()->toString() . '_' . time() . '.pdf';
    }

    public function getTemporaryUrl(Pdf $pdf): string
    {
        return route('pdf.serve', ['storedName' => $pdf->stored_name, 'token' => $this->generateAccessToken($pdf)]);
    }

    private function generateAccessToken(Pdf $pdf): string
    {
        return hash_hmac('sha256', $pdf->stored_name . $pdf->session_id, config('app.key'));
    }
}
