<?php

namespace App\Console\Commands;

use App\Services\SessionService;
use Illuminate\Console\Command;

class CleanupExpiredSessions extends Command
{
    protected $signature = 'pdf:cleanup-sessions';
    protected $description = 'Delete expired PDF sessions and associated files';

    public function handle(SessionService $sessionService): int
    {
        $this->info('Cleaning up expired PDF sessions...');
        $count = $sessionService->cleanup();
        $this->info("Deleted {$count} expired sessions.");
        return Command::SUCCESS;
    }
}
