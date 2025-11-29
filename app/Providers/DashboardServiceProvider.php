<?php

namespace App\Providers;

use App\Services\DashboardChatService;
use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind DashboardChatService as a singleton
        $this->app->singleton(DashboardChatService::class, function ($app) {
            return new DashboardChatService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}