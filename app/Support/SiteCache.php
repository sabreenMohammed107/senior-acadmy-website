<?php

namespace App\Support;

use App\Models\FormSubmission;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use App\Models\VideoWatch;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Keeps what the public pages are built from (courses, stories, settings, ...) in the cache, so a page
 * view costs a few cache reads instead of 100+ queries. Saving or deleting any content model empties it
 * (see AppServiceProvider), so admin edits show on the site at once.
 *
 * The cache holds plain arrays only (config/cache.php allows no objects), so models are kept as their
 * attributes and rebuilt on the way out.
 */
class SiteCache
{
    /** Models that never show on the public pages: changing them leaves the cache alone. */
    public const IGNORE = [FormSubmission::class, NewsletterSubscriber::class, User::class, VideoWatch::class];

    protected const VERSION = 'site.version';

    protected const KEYS = 'site.keys';

    /** How long anything is kept at most, even with no edits (window.PROOF carries today's date). */
    protected const TTL = 6 * 3600;

    protected ?string $version = null;

    public function remember(string $name, Closure $build): mixed
    {
        $key = $this->key($name);

        return Cache::remember($key, self::TTL, function () use ($key, $build) {
            // Remember the key, so flush() can delete it rather than leave it to expire.
            Cache::forever(self::KEYS, array_values(array_unique([...Cache::get(self::KEYS, []), $key])));

            return $build();
        });
    }

    /**
     * Data for a page script, cached as the JSON the layout prints into a <script>. Encoded as Blade's
     * @json does (<, >, &, ' and " escaped), so no text from the database can end the script tag.
     */
    public function json(string $name, Closure $build): string
    {
        return $this->remember($name.'.json', fn () => json_encode($build(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR));
    }

    /**
     * Rows of one model, cached as attributes.
     *
     * @template T of Model
     *
     * @param  class-string<T>  $class
     * @param  Closure(): \Illuminate\Support\Collection<int, T>  $query
     * @return Collection<int, T>
     */
    public function models(string $class, string $name, Closure $query): Collection
    {
        return $class::hydrate($this->remember($name, fn () => $query()->map->getAttributes()->all()));
    }

    /**
     * One model (or none), cached as attributes.
     *
     * @template T of Model
     *
     * @param  class-string<T>  $class
     * @param  Closure(): ?T  $query
     * @return T|null
     */
    public function model(string $class, string $name, Closure $query): ?Model
    {
        // false stands for "no row": the cache treats null as a miss.
        $attributes = $this->remember($name, fn () => $query()?->getAttributes() ?? false);

        return $attributes ? (new $class)->newFromBuilder($attributes) : null;
    }

    /** Forget everything cached for the site. Called when content changes. */
    public function flush(): void
    {
        foreach (Cache::pull(self::KEYS, []) as $key) {
            Cache::forget($key);
        }
        // A new version also hides anything a request that started before this edit is about to write.
        Cache::forever(self::VERSION, $this->version = Str::random(12));
    }

    protected function key(string $name): string
    {
        $this->version ??= Cache::rememberForever(self::VERSION, fn () => Str::random(12));

        // Image links follow the request's host (media_url), so each host gets its own copy.
        return 'site.'.$this->version.'.'.substr(md5(url('/')), 0, 8).'.'.$name;
    }
}
