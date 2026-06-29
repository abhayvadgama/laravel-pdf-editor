<?php

namespace App\Http\Controllers;

use App\Models\Pdf;
use App\Services\PdfDownloadService;
use App\Services\PdfVersionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function __construct(
        private readonly PdfDownloadService $downloadService,
        private readonly PdfVersionService $versionService
    ) {}

    public function editor()
    {
        return view('pages.editor');
    }

    public function serve(int $id, string $token)
    {
        $pdf = Pdf::findOrFail($id);

        $expectedToken = hash_hmac('sha256', $pdf->stored_name . $pdf->session_id, config('app.key'));
        abort_unless(hash_equals($expectedToken, $token), 403, 'Access denied.');
        abort_unless(Storage::exists($pdf->storage_path), 404, 'PDF not found.');

        return response()->stream(function () use ($pdf) {
            $stream = Storage::readStream($pdf->storage_path);
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $pdf->original_name . '"',
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(string $token)
    {
        $version = $this->versionService->findByToken($token);
        abort_unless($version, 404, 'Download link expired or invalid.');

        return $this->downloadService->downloadVersion($version);
    }

    public function downloadOriginal(int $id, string $token)
    {
        $pdf = Pdf::findOrFail($id);
        abort_unless($this->downloadService->validateOriginalToken($pdf, $token), 403, 'Access denied.');

        return $this->downloadService->downloadOriginal($pdf);
    }

    public function saveBlob(Request $request)
    {
        $request->validate([
            'pdf_id' => 'required|integer|exists:pdfs,id',
            'blob' => 'required|string',
        ]);

        try {
            $pdf = Pdf::findOrFail($request->pdf_id);
            $pdfContent = base64_decode($request->blob);

            if ($pdfContent === false || strlen($pdfContent) < 5) {
                return response()->json(['error' => 'Invalid PDF data'], 422);
            }

            $version = app(PdfVersionService::class)->createVersion($pdf, $pdfContent);
            $downloadUrl = $this->downloadService->getDownloadUrl($version);

            return response()->json([
                'success' => true,
                'download_url' => $downloadUrl,
                'version_number' => $version->version_number,
            ]);

        } catch (\Exception $e) {
            logger()->error('Save blob error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to save PDF'], 500);
        }
    }
}
