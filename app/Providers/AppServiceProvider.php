<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // Free hosts terminate HTTPS at their proxy, but the container only
        // sees plain HTTP. Force HTTPS so asset and form URLs stay secure.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
