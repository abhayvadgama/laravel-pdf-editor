<?php

namespace App\Repositories;

use App\Models\PdfVersion;
use App\Repositories\Contracts\PdfVersionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PdfVersionRepository implements PdfVersionRepositoryInterface
{
    public function create(array $data): PdfVersion
    {
        return PdfVersion::create($data);
    }

    public function findByToken(string $token): ?PdfVersion
    {
        return PdfVersion::where('download_token', $token)
            ->where('token_expires_at', '>', now())
            ->with('pdf')
            ->first();
    }

    public function getVersionsForPdf(int $pdfId): Collection
    {
        return PdfVersion::where('pdf_id', $pdfId)
            ->orderByDesc('version_number')
            ->get();
    }

    public function getNextVersionNumber(int $pdfId): int
    {
        $latest = PdfVersion::where('pdf_id', $pdfId)->max('version_number');
        return ($latest ?? 0) + 1;
    }
}
