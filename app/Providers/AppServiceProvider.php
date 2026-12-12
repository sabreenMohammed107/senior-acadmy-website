<?php

namespace App\Providers;

use App\Support\SiteCache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SiteCache::class);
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

        // WhatsApp clicks reported to Meta (FormController::contact): a person clicks a few times, a script many.
        RateLimiter::for('clicks', fn (Request $request) => Limit::perMinute(20)->by('click:'.$request->ip()));

        // Intro video watch time (VideoWatchController): a report every 15 seconds and on each play or pause. Counted per
        // visit, since one mobile network puts many visitors behind the same IP.
        RateLimiter::for('watches', fn (Request $request) => [
            Limit::perMinute(40)->by('watch:'.$request->ip().':'.substr((string) $request->string('visit'), 0, 40)),
            Limit::perMinute(600)->by('watches:'.$request->ip()),
        ]);

        // Any edit to the site's content (from the admin, a seeder or tinker) empties the pages' cache.
        Event::listen(['eloquent.saved: *', 'eloquent.deleted: *'], function (string $event, array $payload) {
            if (! in_array($payload[0]::class, SiteCache::IGNORE, true)) {
                app(SiteCache::class)->flush();
            }
        });
    }
}
