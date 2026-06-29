<?php

namespace App\Providers;

use App\Repositories\Contracts\PdfEditRepositoryInterface;
use App\Repositories\Contracts\PdfRepositoryInterface;
use App\Repositories\Contracts\PdfVersionRepositoryInterface;
use App\Repositories\Contracts\SessionRepositoryInterface;
use App\Repositories\PdfEditRepository;
use App\Repositories\PdfRepository;
use App\Repositories\PdfVersionRepository;
use App\Repositories\SessionRepository;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SessionRepositoryInterface::class, SessionRepository::class);
        $this->app->bind(PdfRepositoryInterface::class, PdfRepository::class);
        $this->app->bind(PdfEditRepositoryInterface::class, PdfEditRepository::class);
        $this->app->bind(PdfVersionRepositoryInterface::class, PdfVersionRepository::class);
    }

    public function boot(): void
    {
        Schedule::command('pdf:cleanup-sessions')->hourly();
    }
}
