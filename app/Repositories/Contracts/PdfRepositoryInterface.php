<?php

namespace App\Repositories\Contracts;

use App\Models\Pdf;

interface PdfRepositoryInterface
{
    public function create(array $data): Pdf;
    public function findById(int $id): ?Pdf;
    public function findBySession(int $sessionId): ?Pdf;
    public function updatePageCount(int $id, int $pageCount): void;
    public function deleteBySessionId(int $sessionId): void;
}
