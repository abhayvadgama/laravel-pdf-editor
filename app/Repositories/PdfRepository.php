<?php

namespace App\Repositories;

use App\Models\Pdf;
use App\Repositories\Contracts\PdfRepositoryInterface;

class PdfRepository implements PdfRepositoryInterface
{
    public function create(array $data): Pdf
    {
        return Pdf::create($data);
    }

    public function findById(int $id): ?Pdf
    {
        return Pdf::with(['edit', 'versions'])->find($id);
    }

    public function findBySession(int $sessionId): ?Pdf
    {
        return Pdf::with(['edit', 'latestVersion'])
            ->where('session_id', $sessionId)
            ->latest()
            ->first();
    }

    public function updatePageCount(int $id, int $pageCount): void
    {
        Pdf::where('id', $id)->update(['page_count' => $pageCount]);
    }

    public function deleteBySessionId(int $sessionId): void
    {
        Pdf::where('session_id', $sessionId)->delete();
    }
}
