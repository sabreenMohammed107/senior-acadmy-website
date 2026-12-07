<?php

namespace App\Admin;

/**
 * The admin resources listed in config/admin.php, looked up by slug.
 */
class Registry
{
    /** @return array<string, class-string<resource>> */
    public static function all(): array
    {
        $out = [];
        foreach (config('admin.resources') as $class) {
            $out[$class::$slug] = $class;
        }

        return $out;
    }

    /** @return class-string<resource> */
    public static function find(string $slug): string
    {
        return static::all()[$slug] ?? abort(404);
    }

    /** Sidebar groups: [group => [resource class, ...]]. */
    public static function navigation(): array
    {
        $groups = [];
        foreach (static::all() as $class) {
            $groups[$class::$group][] = $class;
        }

        return $groups;
    }

    /** Icon names commonly used by the site's content (see public/assets/js/app.js). */
    public static function siteIcons(): array
    {
        return ['infinity', 'terminal', 'container', 'wheel', 'layers', 'cloud', 'pipeline', 'chart', 'shield', 'flask', 'users', 'group', 'rocket', 'award', 'briefcase', 'map', 'refresh', 'play', 'building', 'card', 'globe', 'star', 'book', 'calendar', 'phone', 'branch', 'upload', 'search', 'clock', 'check', 'lock', 'mail', 'pin', 'wa', 'fb'];
    }
}
