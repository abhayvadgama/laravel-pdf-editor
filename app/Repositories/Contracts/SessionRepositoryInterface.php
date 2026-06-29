<?php

namespace App\Repositories\Contracts;

use App\Models\PdfSession;

interface SessionRepositoryInterface
{
    public function create(array $data): PdfSession;
    public function findByUuid(string $uuid): ?PdfSession;
    public function deleteExpired(): int;
}
