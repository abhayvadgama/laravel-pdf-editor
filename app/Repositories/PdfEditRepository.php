<?php

namespace App\Repositories;

use App\Models\PdfEdit;
use App\Repositories\Contracts\PdfEditRepositoryInterface;

class PdfEditRepository implements PdfEditRepositoryInterface
{
    public function upsert(int $pdfId, array $editorJson): PdfEdit
    {
        return PdfEdit::updateOrCreate(
            ['pdf_id' => $pdfId],
            [
                'editor_json' => $editorJson,
                'autosaved_at' => now(),
            ]
        );
    }

    public function findByPdfId(int $pdfId): ?PdfEdit
    {
        return PdfEdit::where('pdf_id', $pdfId)->first();
    }
}
