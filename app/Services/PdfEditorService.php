<?php

namespace App\Services;

use App\Models\PdfEdit;
use App\Repositories\Contracts\PdfEditRepositoryInterface;

class PdfEditorService
{
    public function __construct(
        private readonly PdfEditRepositoryInterface $editRepository
    ) {}

    public function autosave(int $pdfId, array $editorJson): PdfEdit
    {
        return $this->editRepository->upsert($pdfId, $editorJson);
    }

    public function getEditorState(int $pdfId): ?array
    {
        $edit = $this->editRepository->findByPdfId($pdfId);
        return $edit?->editor_json;
    }
}
