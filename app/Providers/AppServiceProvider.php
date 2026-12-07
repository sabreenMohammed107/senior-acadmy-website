<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // The site's public forms: enough for a person, not for a script.
        RateLimiter::for('forms', fn (Request $request) => [
            Limit::perMinute(6)->by('minute:'.$request->ip()),
            Limit::perDay(60)->by('day:'.$request->ip()),
        ]);
    }
}
