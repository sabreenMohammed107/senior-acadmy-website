<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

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
     * Public URL for a stored image or file path.
     * Seeded content lives in public/assets ("assets/..."); admin uploads go to the
     * public disk ("uploads/..."). Full URLs are returned unchanged.
     */
    function media_url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (preg_match('#^(https?:)?//#i', $path)) {
            return $path;
        }
        $path = ltrim($path, '/');

        return str_starts_with($path, 'assets/') ? asset($path) : Storage::disk('public')->url($path);
    }
}
