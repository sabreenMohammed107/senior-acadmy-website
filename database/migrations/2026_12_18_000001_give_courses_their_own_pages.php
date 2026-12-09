<?php

use App\Models\Course;
use App\Models\Page;
use App\Models\Setting;
use App\Support\SiteCache;
use Database\Seeders\PageSeeder;
use Illuminate\Database\Migrations\Migration;

/*
 * Each course now has its own address (/courses/devops-diploma) for Google to index.
 * - The three main courses get their SEO row under "الصفحات و SEO" (key = the course's slug); the DevOps
 *   diploma's share-link row already was one.
 * - Pages with no meta description get one, and the home page a title that says what the site is.
 *   Only empty fields (and the home title while it is still the bare site name) are filled.
 * - Links saved in the settings (menus, buttons) move from /courses#slug to /courses/slug.
 */
return new class extends Migration
{
    public function up(): void
    {
        $seed = collect(PageSeeder::pages())->keyBy('key');

        foreach (['aws-pro', 'devops-workshop'] as $key) {
            if (! Page::where('key', $key)->exists()) {
                Page::create($seed[$key]);
            }
        }

        Page::where('key', 'devops-diploma')->where('name', 'دبلومة DevOps (لينك المشاركة)')
            ->update(['name' => $seed['devops-diploma']['name']]);

        Page::where('key', 'home')->where('title', 'Senior Academy')->update(['title' => $seed['home']['title']]);

        foreach (['home', 'about', 'blog', 'jobs', 'instructor', 'job-seeker'] as $key) {
            Page::where('key', $key)->where(fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', ''))
                ->update(['meta_description' => $seed[$key]['meta_description']]);
        }

        $slugs = Course::pluck('slug')->all();
        Setting::where('value', 'like', '%/courses#%')->get()->each(function (Setting $s) use ($slugs) {
            $value = preg_replace_callback('~/courses#([a-z0-9_-]+)~i',
                fn ($m) => in_array($m[1], $slugs, true) ? '/courses/'.$m[1] : $m[0], $s->getRawOriginal('value'));
            if ($value !== $s->getRawOriginal('value')) {
                $s->forceFill(['value' => $value])->save(); // saving clears the settings cache
            }
        });

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
