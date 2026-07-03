<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\EmailDispatcher;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!app()->runningInConsole()) {
            try {
                app(EmailDispatcher::class)->dispatch();
            } catch (\Throwable $e) {
                // Silently fail — email must NEVER break pages
            }
        }
    }
}
