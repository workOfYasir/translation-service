<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\TranslationRepositoryInterface;
use App\Repositories\TranslationRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(TranslationRepositoryInterface::class, TranslationRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
