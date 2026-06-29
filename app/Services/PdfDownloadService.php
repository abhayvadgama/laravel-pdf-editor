<?php

namespace App\Services;

use App\Models\Pdf;
use App\Models\PdfVersion;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PdfDownloadService
{
    public function downloadOriginal(Pdf $pdf): StreamedResponse
    {
        abort_unless(Storage::exists($pdf->storage_path), 404, 'PDF not found.');

        return Storage::download($pdf->storage_path, $pdf->original_name, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $pdf->original_name . '"',
        ]);
    }

    public function downloadVersion(PdfVersion $version): StreamedResponse
    {
        abort_unless(Storage::exists($version->storage_path), 404, 'PDF version not found.');

        $filename = 'edited_' . $version->pdf->original_name;

        return Storage::download($version->storage_path, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function getDownloadUrl(PdfVersion $version): string
    {
        if ($version->isTokenExpired()) {
            $version->refreshToken();
        }

        return route('pdf.download', ['token' => $version->download_token]);
    }

    public function getOriginalDownloadUrl(Pdf $pdf): string
    {
        $token = hash_hmac('sha256', $pdf->stored_name . $pdf->session_id, config('app.key'));
        return route('pdf.download.original', ['id' => $pdf->id, 'token' => $token]);
    }

    public function validateOriginalToken(Pdf $pdf, string $token): bool
    {
        $expected = hash_hmac('sha256', $pdf->stored_name . $pdf->session_id, config('app.key'));
        return hash_equals($expected, $token);
    }
}
