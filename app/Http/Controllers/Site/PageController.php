<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Course;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PastTrainer;
use App\Models\SuccessStory;
use App\Models\TimelineEvent;
use App\Models\Trainer;
use App\Support\ArticleBody;
use App\Support\CourseText;
use App\Support\Scholarships;
use App\Support\Seo;
use App\Support\SiteCache;
use App\Support\SiteData;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

/**
 * The public pages. Each view is the static page's markup; the data its scripts
 * read (window.SD, PROOF, SITE and PAGE) is built from the database, and kept in the cache
 * until something is edited (SiteCache).
 */
class PageController extends Controller
{
    /**
     * Resolved per page, not in a constructor: the router keeps a controller between requests
     * in one process (tests, workers), and SiteData remembers the courses it loaded.
     */
    protected ?SiteData $siteData = null;

    protected function data(): SiteData
    {
        return $this->siteData ??= app(SiteData::class);
    }

    protected function cache(): SiteCache
    {
        return app(SiteCache::class);
    }

    public function home(): View
    {
        return $this->page('home', 'home', 'home', fn () => $this->data()->homePage(), ['seo' => ['schema' => Seo::home()]]);
    }

    public function courses(): View
    {
        // the program cards' links, prices and next cohorts, in the page's own markup (the script draws the cards over it)
        $slugs = $this->cache()->remember('program-slugs', fn () => $this->data()->courses()->whereNotNull('program_key')->sortBy('card_number')->pluck('slug')->all());

        return $this->page('courses', 'courses', 'courses', fn () => $this->data()->coursesPage(), [
            'programs' => array_map(fn ($slug) => $this->courseText($slug), array_values($slugs)),
        ]);
    }

    /** A course's content for crawlers that do not run the page's scripts (most AI engines'): the partial course-text's data. */
    protected function courseText(string $slug): array
    {
        $data = $this->cache()->remember('course-text.'.$slug, fn () => $this->data()->courseText($slug));

        return [
            'c' => $data['course'],
            // worked out on each request, not cached: a cohort starts at midnight
            'text' => new CourseText($data['course'], $data['schedule'], $data['lead']),
            'reviews' => $data['reviews'],
            'contact' => $data['contact'],
        ];
    }

    /**
     * A course's own address (/courses/devops-diploma), the one Google indexes: the same page as
     * /courses, opened on the course, with the course's title, description and structured data.
     */
    public function course(Course $course): View
    {
        abort_unless($course->is_active, 404);

        $content = $this->courseText($course->slug);

        return $this->page('courses', 'courses', 'courses', fn () => $this->data()->coursesPage(), [
            'course' => $course,
            'courseText' => $content,
            'seo' => Seo::course($course, $this->pageRecord($course->slug), $content['text']),
        ]);
    }

    public function about(): View
    {
        $c = $this->cache();

        return $this->page('about', 'about', 'about', fn () => $this->data()->aboutPage(), [
            'timeline' => $c->models(TimelineEvent::class, 'about.timeline', fn () => TimelineEvent::orderBy('sort_order')->get()),
            'trainers' => $c->models(Trainer::class, 'about.trainers', fn () => Trainer::where('is_active', true)->orderBy('sort_order')->get()),
            'pastTrainers' => $c->models(PastTrainer::class, 'about.past_trainers', fn () => PastTrainer::where('is_active', true)->orderBy('sort_order')->get()),
            'stories' => $c->models(SuccessStory::class, 'about.stories', fn () => SuccessStory::where('is_published', true)
                ->orderByRaw('proof is null')->orderBy('sort_order')->get()),
            'partners' => $c->models(Partner::class, 'about.partners', fn () => Partner::where('is_active', true)->orderBy('sort_order')->get()),
            'gallery' => $c->models(GalleryItem::class, 'about.gallery', fn () => GalleryItem::where('is_active', true)
                ->whereHas('album', fn ($q) => $q->where('collection', 'about'))->orderBy('sort_order')->get()),
        ]);
    }

    public function testimonials(): View
    {
        return $this->page('testimonials', 'testimonials', 'testimonials', fn () => $this->data()->testimonialsPage());
    }

    public function blog(): View
    {
        return $this->page('blog', 'blog', 'blog', null, ['articles' => $this->articles()]);
    }

    /** An article's own address (/blog/docker-tutorial): its text is in the page's markup, for search engines. */
    public function article(Article $article): View
    {
        abort_unless($article->is_published, 404);

        // three more to read: the same topic first, then the ones that come after it in the list
        $all = $this->articles();
        $at = (int) $all->search(fn (Article $a) => $a->slug === $article->slug);
        $more = $all->slice($at + 1)->concat($all->slice(0, $at))
            ->sortBy(fn (Article $a) => $a->tag === $article->tag ? 0 : 1)->take(3);

        return $this->page('blog', 'article', 'blog', null, [
            'article' => $article,
            'body' => $this->cache()->remember('article.'.$article->slug, fn () => ArticleBody::render($article)),
            'more' => $more,
            'seo' => Seo::article($article),
        ]);
    }

    /** @return Collection<int, Article> what the cards show, without the texts */
    protected function articles(): Collection
    {
        return $this->cache()->models(Article::class, 'articles', fn () => Article::listed()
            ->get(['id', 'slug', 'kind', 'tag', 'title', 'excerpt', 'cover_image', 'read_minutes', 'published_at']));
    }

    public function jobs(): View
    {
        return $this->page('jobs', 'jobs', 'jobs');
    }

    public function instructor(): View
    {
        return $this->page('instructor', 'instructor', 'instructor', fn () => $this->data()->instructorPage());
    }

    public function jobSeeker(): View
    {
        return $this->page('job-seeker', 'job-seeker', 'seeker', fn () => $this->data()->jobSeekerPage());
    }

    /** The scholarships run with EFE Egypt. Off (404) until the admin switches it on; an admin can preview it before that. */
    public function scholarships(): View
    {
        $published = Scholarships::published();
        abort_unless($published || auth()->user()?->is_admin, 404);

        return $this->page('scholarships', 'scholarships', 'scholarships', null, ['seo' => [
            'title' => 'منحة EFE Egypt الممولة: Flutter و DevOps و System Admin | '.setting('general.site_name', 'Senior Academy'),
            'description' => 'منح تدريب ممولة بالكامل من EFE Egypt مع Senior Academy في مدينة نصر: Full Stack Flutter و DevOps و System Administration & Cloud. شوف الشروط والرسوم وقدّم أونلاين.',
            'image' => asset('assets/scholarships/og.jpg'),
            'ogTitle' => 'صورة التخرج الجاية ناقصها حد. يمكن إنت؟',
            'noindex' => ! $published,
            'schema' => Scholarships::schema(),
        ]]);
    }

    public function login(): View
    {
        // the student portal: no use to anyone arriving from a search
        return $this->page('login', 'login', 'login', null, ['seo' => ['noindex' => true]]);
    }

    public function privacy(): View
    {
        return $this->legal('privacy', 'سياسة الخصوصية',
            'إزاي Senior Academy بتجمع بياناتك وتستخدمها وتحميها: الفورمات، الكوكيز، Google Analytics و Meta Pixel، وحقوقك في بياناتك.');
    }

    public function terms(): View
    {
        return $this->legal('terms', 'الشروط والأحكام',
            'شروط استخدام موقع Senior Academy والحجز في الكورسات والدبلومات: الدفع، الانسحاب والاسترداد، الملكية الفكرية وخدمات التوظيف.');
    }

    /** The static legal pages: their text is in the view, the title and description here (they have no pages row). */
    protected function legal(string $view, string $title, string $description): View
    {
        return $this->page($view, $view, 'legal', null, ['seo' => [
            'title' => $title.' | '.setting('general.site_name', 'Senior Academy'),
            'description' => $description,
        ]]);
    }

    /** @param  (Closure(): array)|null  $pageData  window.PAGE, built only when it is not cached */
    protected function page(string $key, string $view, string $bodyPage, ?Closure $pageData = null, array $extra = []): View
    {
        $this->siteData = null;
        $c = $this->cache();

        return view('site.pages.'.$view, $extra + [
            'page' => $this->pageRecord($key),
            'bodyPage' => $bodyPage,
            // The scripts' data, as the JSON the layout prints (see SiteCache::json).
            'site' => $c->json('site', fn () => $this->data()->site()),
            'sd' => $c->json('sd', fn () => $this->data()->sd()),
            'proof' => $c->json('proof', fn () => $this->data()->proof()),
            'pageData' => $pageData ? $c->json('page-data.'.$key, $pageData) : null,
            // Plain course rows (no relations) for the markup; the scripts get the full data in window.SD.
            'courses' => $c->models(Course::class, 'courses', fn () => Course::where('is_active', true)->orderBy('sort_order')->get()),
        ]);
    }

    protected function pageRecord(string $key): ?Page
    {
        return $this->cache()->model(Page::class, 'page.'.$key, fn () => Page::firstWhere('key', $key));
    }
}
