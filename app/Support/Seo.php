<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Course;
use App\Models\Page;
use Illuminate\Support\Str;

/**
 * What search engines read beyond the visible page: the title, description and canonical
 * address of a course's own page, and the schema.org data the layout prints as JSON-LD.
 */
class Seo
{
    /** The site's name, as the layout and the structured data give it. */
    public static function siteName(): string
    {
        return (string) setting('general.site_name', 'Senior Academy');
    }

    /** The home page's EducationalOrganization and WebSite, so Google shows the right name and logo. */
    public static function home(): array
    {
        // the social icons, then the extra pages the admin lists one per line (the Google Business Profile, a second Facebook page)
        $sameAs = collect(['facebook', 'instagram', 'linkedin', 'youtube', 'tiktok'])
            ->map(fn ($k) => setting('social.'.$k))
            ->merge(preg_split('/\s+/', (string) setting('seo.same_as', '')))
            ->filter(fn ($u) => filter_var($u, FILTER_VALIDATE_URL))->unique()->values()->all();

        $org = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            '@id' => url('/').'#org',
            'name' => self::siteName(),
            'alternateName' => ['Senior Steps', 'سينيور أكاديمي'],
            'url' => url('/'),
            'logo' => media_url(setting('general.mark', 'assets/senior-mark.png')),
            'sameAs' => $sameAs ?: null,
            // the same name, address and phone as the Google Business Profile, so Google ties the two together
            'telephone' => setting('contact.mobile_intl') ?: null,
            'address' => filled(setting('contact.address')) ? [
                '@type' => 'PostalAddress',
                'streetAddress' => (string) setting('contact.address'),
                'addressLocality' => 'Nasr City',
                'addressRegion' => 'Cairo',
                'addressCountry' => 'EG',
            ] : null,
            'hasMap' => setting('contact.map_url') ?: null,
        ]);

        return [
            'orgLd' => $org,
            'siteLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => self::siteName(),
                'alternateName' => ['Senior Steps', 'سينيور أكاديمي'],
                'url' => url('/'),
                'inLanguage' => 'ar',
                'publisher' => ['@id' => url('/').'#org'],
            ],
        ];
    }

    /**
     * A course's own page. Its SEO text is the pages row named by the course's slug, edited under
     * "الصفحات و SEO"; a course without one gets a title and description made from its own fields.
     *
     * @return array{title: string, description: string, canonical: string, image: ?string, ogTitle: string, ogDescription: string, schema: array}
     */
    public static function course(Course $course, ?Page $page, ?CourseText $text = null): array
    {
        $url = url('/courses/'.$course->slug);
        $name = $course->title;
        $title = $page?->title ?: $name.' — '.self::siteName();
        $description = $page?->meta_description ?: self::clip($course->description);

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $url,
            'image' => $page?->og_image ? media_url($page->og_image) : null,
            'ogTitle' => $page?->og_title ?: $title,
            'ogDescription' => $page?->og_description ?: $description,
            'schema' => [
                'courseLd' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'Course',
                    'name' => $course->title_en ?: $name,
                    'alternateName' => $course->title_en ? $name : null,
                    'description' => self::clip($course->description, 500),
                    'url' => $url,
                    'inLanguage' => 'ar',
                    'provider' => ['@type' => 'Organization', 'name' => self::siteName(), 'sameAs' => url('/')],
                ]) + ($text?->schema() ?? []),
                'crumbsLd' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'الكورسات', 'item' => url('/courses')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $name, 'item' => $url],
                    ],
                ],
            ],
        ];
    }

    /** An article's own page: its title, the excerpt as the description, the cover, and BlogPosting data. */
    public static function article(Article $article): array
    {
        $url = url('/blog/'.$article->slug);
        $title = $article->seo_title ?: $article->title;
        $description = self::clip($article->excerpt);
        $image = $article->cover_image ? media_url($article->cover_image) : null;
        $org = [
            '@type' => 'EducationalOrganization',
            '@id' => url('/').'#org',
            'name' => self::siteName(),
            'url' => url('/'),
            'logo' => ['@type' => 'ImageObject', 'url' => media_url(setting('general.mark', 'assets/senior-mark.png'))],
        ];

        return [
            'title' => $title.' | '.self::siteName(),
            'description' => $description,
            'canonical' => $url,
            'image' => $image,
            'ogTitle' => $article->title,
            'ogDescription' => $description,
            'ogType' => 'article',
            'published' => $article->published_at?->toDateString(),
            'schema' => [
                'articleLd' => array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'BlogPosting',
                    'headline' => $article->title,
                    'description' => $description,
                    'image' => $image ? [$image] : null,
                    'datePublished' => $article->published_at?->toDateString(),
                    'dateModified' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
                    'inLanguage' => 'ar',
                    'articleSection' => $article->tag,
                    'mainEntityOfPage' => $url,
                    'author' => $org,
                    'publisher' => $org,
                ]),
                'crumbsLd' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'المقالات التقنية', 'item' => url('/blog')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => $url],
                    ],
                ],
            ],
        ];
    }

    /** Plain text on one line, cut at a word near $max characters. */
    public static function clip(?string $text, int $max = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)));

        return Str::limit($text, $max, '…', preserveWords: true);
    }
}
