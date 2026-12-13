<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Course;
use App\Models\Page;
use App\Support\Scholarships;
use App\Support\SiteCache;
use Illuminate\Http\Response;

/**
 * /sitemap.xml: every public page Google should index, the three main courses right after the
 * courses page and every article after the blog. robots.txt points to it; it is kept in the cache until something is edited.
 */
class SitemapController extends Controller
{
    /** Pages by their key in the pages table; login is left out (noindex). */
    protected const PAGES = ['home' => '/', 'courses' => '/courses', 'about' => '/about', 'testimonials' => '/testimonials',
        'jobs' => '/jobs', 'blog' => '/blog', 'instructor' => '/instructor', 'job-seeker' => '/job-seeker',
        'privacy' => '/privacy-policy', 'terms' => '/terms'];

    public function __invoke(SiteCache $cache): Response
    {
        $xml = $cache->remember('sitemap', fn () => view('site.sitemap', ['urls' => $this->urls()])->render());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /** @return list<array{loc: string, lastmod: ?string}> */
    protected function urls(): array
    {
        $pages = Page::whereIn('key', array_keys(self::PAGES))->pluck('updated_at', 'key');
        $entry = fn (string $path, $at) => ['loc' => url($path), 'lastmod' => $at?->toAtomString()];

        $urls = [];
        foreach (self::PAGES as $key => $path) {
            $urls[] = $entry($path, $pages[$key] ?? null);

            if ($key === 'home' && Scholarships::published()) {
                $urls[] = $entry('/scholarships', null);
            }

            if ($key === 'courses') {
                // the main courses (featured 1, 2, 3) first, then the rest in the site's order
                Course::where('is_active', true)->orderByRaw('featured_rank is null')->orderBy('featured_rank')->orderBy('sort_order')
                    ->get(['slug', 'updated_at'])
                    ->each(function (Course $c) use (&$urls, $entry) {
                        $urls[] = $entry('/courses/'.$c->slug, $c->updated_at);
                    });
            }

            if ($key === 'blog') {
                Article::listed()->get(['slug', 'updated_at'])
                    ->each(function (Article $a) use (&$urls, $entry) {
                        $urls[] = $entry('/blog/'.$a->slug, $a->updated_at);
                    });
            }
        }

        return $urls;
    }
}
