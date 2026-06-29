<?php

namespace App\Services;

use App\Models\PdfSession;
use App\Repositories\Contracts\SessionRepositoryInterface;
use Illuminate\Http\Request;

class SessionService
{
    public function __construct(
        private readonly SessionRepositoryInterface $sessionRepository
    ) {}

    public function getOrCreate(Request $request): PdfSession
    {
        $uuid = $request->cookie('pdf_session_uuid');

        if ($uuid) {
            $session = $this->sessionRepository->findByUuid($uuid);
            if ($session && !$session->isExpired()) {
                return $session;
            }
        }

        return $this->create($request);
    }

    public function create(Request $request): PdfSession
    {
        return $this->sessionRepository->create([
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'expires_at' => now()->addHours(config('pdf.session_expiry_hours', 24)),
        ]);
    }

    public function findByUuid(string $uuid): ?PdfSession
    {
        return $this->sessionRepository->findByUuid($uuid);
    }

    public function cleanup(): int
    {
        return $this->sessionRepository->deleteExpired();
    }
}
