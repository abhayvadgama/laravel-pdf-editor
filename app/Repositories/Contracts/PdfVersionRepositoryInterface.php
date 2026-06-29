<?php

namespace App\Repositories\Contracts;

use App\Models\PdfVersion;
use Illuminate\Database\Eloquent\Collection;

interface PdfVersionRepositoryInterface
{
    public function create(array $data): PdfVersion;
    public function findByToken(string $token): ?PdfVersion;
    public function getVersionsForPdf(int $pdfId): Collection;
    public function getNextVersionNumber(int $pdfId): int;
}
