<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // Tambahan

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
        // Tambahan: Paksa HTTPS di production biar CSS/JS gak diblokir browser
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}