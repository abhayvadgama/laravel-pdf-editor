<?php

namespace App\Repositories;

use App\Models\PdfSession;
use App\Repositories\Contracts\SessionRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class SessionRepository implements SessionRepositoryInterface
{
    public function create(array $data): PdfSession
    {
        return PdfSession::create($data);
    }

    public function findByUuid(string $uuid): ?PdfSession
    {
        return PdfSession::where('session_uuid', $uuid)->first();
    }

    public function deleteExpired(): int
    {
        $sessions = PdfSession::expired()->with('pdfs.versions')->get();
        $count = 0;

        foreach ($sessions as $session) {
            foreach ($session->pdfs as $pdf) {
                Storage::delete($pdf->storage_path);
                foreach ($pdf->versions as $version) {
                    Storage::delete($version->storage_path);
                }
            }
            $session->delete();
            $count++;
        }

        return $count;
    }
}
