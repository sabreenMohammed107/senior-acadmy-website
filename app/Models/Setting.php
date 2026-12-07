<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = ['id'];

    public const CACHE_KEY = 'settings.all';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::memo()->forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::memo()->forget(self::CACHE_KEY));
    }

    /**
     * All settings as [group => [key => value]], JSON values decoded.
     * Read from the cache once per request (memo), however many times setting() is called.
     */
    public static function allGrouped(): array
    {
        return Cache::memo()->rememberForever(self::CACHE_KEY, function () {
            $out = [];
            foreach (static::query()->orderBy('sort_order')->get() as $s) {
                $out[$s->group][$s->key] = $s->typedValue();
            }

            return $out;
        });
    }

    /**
     * Read one setting: Setting::get('contact.mobile').
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        [$group, $name] = explode('.', $key, 2);

        return static::allGrouped()[$group][$name] ?? $default;
    }

    public function typedValue(): mixed
    {
        return match ($this->type) {
            'json' => json_decode((string) $this->value, true),
            'boolean' => (bool) $this->value,
            'number' => is_numeric($this->value) ? $this->value + 0 : null,
            default => $this->value,
        };
    }
}
