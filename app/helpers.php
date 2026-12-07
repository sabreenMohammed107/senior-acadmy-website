<?php

use App\Models\Setting;
use App\Models\Stat;
use Illuminate\Support\Collection;

if (! function_exists('setting')) {
    /**
     * Read a setting by "group.key".
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('media_url')) {
    /**
     * Public URL for a stored image or file path. Paths are relative to public/:
     * seeded files are "assets/...", admin uploads are "uploads/...".
     * Full URLs are returned unchanged.
     */
    function media_url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (preg_match('#^(https?:)?//#i', $path)) {
            return $path;
        }

        // asset() follows the current request's host, so links work on any domain the site is served from.
        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('stats')) {
    /**
     * The numbers of one stats group (e.g. "home_band"), in display order.
     *
     * @return Collection<int, Stat>
     */
    function stats(string $group): Collection
    {
        return Stat::where('group', $group)->orderBy('sort_order')->get();
    }
}
