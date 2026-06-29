<?php

namespace App\Repositories\Contracts;

use App\Models\PdfEdit;

interface PdfEditRepositoryInterface
{
    public function upsert(int $pdfId, array $editorJson): PdfEdit;
    public function findByPdfId(int $pdfId): ?PdfEdit;
}
