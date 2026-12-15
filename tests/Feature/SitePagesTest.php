<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** @return array<string, array{string}> */
    public static function pages(): array
    {
        return collect(['/', '/courses', '/courses/devops-diploma', '/courses/aws-pro', '/courses/devops-workshop', '/about', '/testimonials', '/blog', '/jobs', '/instructor', '/job-seeker', '/login', '/privacy-policy', '/terms'])
            ->mapWithKeys(fn ($url) => [$url => [$url]])->all();
    }

    public function test_about_page_lists_graduates_without_a_proof_and_never_calls_them_drafts(): void
    {
        $this->get('/about')->assertOk()->assertSee('إسراء شعبان')->assertSee('شوف الإثبات')->assertDontSee('مسودة')->assertDontSee('بيتجهّز');
    }

    public function test_every_review_on_the_testimonials_page_has_a_proof_that_exists(): void
    {
        $proof = app(\App\Support\SiteData::class)->proof();

        $this->assertNotEmpty($proof['feedback']);
        foreach ([...$proof['feedback'], ...$proof['hires']] as $row) {
            if (isset($row['proof'])) {
                $this->assertFileExists(public_path(ltrim(parse_url($row['proof'], PHP_URL_PATH), '/')), $row['name']);
            }
        }
        $this->assertSame([], array_column(array_filter($proof['feedback'], fn ($f) => empty($f['proof'])), 'name'));
        $this->assertStringEndsWith('story-omar-tokal.jpg', collect($proof['hires'])->firstWhere('name', 'Omar Tokal')['proof']);
        foreach ($proof['videos'] as $video) {
            $this->assertArrayHasKey('poster', $video, $video['title']);
        }
    }

    #[DataProvider('pages')]
    public function test_public_page_renders(string $url): void
    {
        $this->get($url)->assertOk()->assertSee('window.SITE', false);
    }

    public function test_each_main_course_has_its_own_indexable_page(): void
    {
        $page = $this->get('/courses/aws-pro')->assertOk();
        $page->assertSee('<title>دبلومة Professional AWS Cloud Engineer — Senior Academy</title>', false)
            ->assertSee('<link rel="canonical" href="'.url('/courses/aws-pro').'">', false)
            ->assertSee('<meta name="description" content="20 محاضرة Online', false)
            ->assertSee('<div id="detailView" data-course="aws-pro">', false)
            ->assertSee('<h1 style="margin-top:12px">دبلومة Professional AWS Cloud Engineer</h1>', false)
            ->assertSee('"@type":"Course"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertDontSee('noindex', false);

        // a course with no SEO row of its own gets a title from its name
        $this->get('/courses/kubernetes')->assertOk()->assertSee('<title>Kubernetes CKA — Senior Academy</title>', false);

        $this->get('/courses/no-such-course')->assertNotFound();
    }

    public function test_the_old_devops_share_link_moves_to_the_course_page(): void
    {
        $this->get('/devops-diploma')->assertStatus(301)->assertRedirect('/courses/devops-diploma');
    }

    public function test_sitemap_lists_the_main_courses_after_the_courses_page(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=utf-8')->getContent();

        $locs = (array) simplexml_load_string($xml)->xpath('//*[local-name()="loc"]');
        $locs = array_map('strval', $locs);
        $this->assertSame([url('/'), url('/courses'), url('/courses/devops-diploma'), url('/courses/aws-pro'), url('/courses/devops-workshop')], array_slice($locs, 0, 5));
        $this->assertNotContains(url('/login'), $locs);
        $this->assertContains(url('/privacy-policy'), $locs);
        $this->assertContains(url('/terms'), $locs);
    }

    public function test_google_analytics_loads_only_with_a_measurement_id(): void
    {
        $this->get('/')->assertOk()->assertDontSee('googletagmanager.com/gtag', false);

        Setting::where('group', 'seo')->where('key', 'ga4_id')->first()->update(['value' => 'G-TEST12345']);

        $this->get('/courses/aws-pro')->assertOk()
            ->assertSee('<script async src="https://www.googletagmanager.com/gtag/js?id=G-TEST12345"></script>', false)
            ->assertSee("gtag('config', \"G-TEST12345\")", false);
    }

    public function test_home_has_organization_data_and_login_is_not_indexed(): void
    {
        $this->get('/')->assertOk()->assertSee('"@type":"EducationalOrganization"', false)->assertSee('"@type":"WebSite"', false);
        $this->get('/login')->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_old_html_links_redirect_to_clean_urls(): void
    {
        $this->get('/index.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/courses.html')->assertStatus(301)->assertRedirect('/courses');
    }

    public function test_settings_edits_show_on_the_site(): void
    {
        $label = Setting::where('group', 'general')->where('key', 'login_label')->first();
        $label->value = 'بوابة الطلاب';
        $label->save();

        $this->get('/login')->assertOk()->assertSee('بوابة الطلاب');
    }

    public function test_each_article_has_its_own_indexable_page(): void
    {
        $page = $this->get('/blog/docker-tutorial')->assertOk();
        $page->assertSee('<title>شرح Docker بالعربي للمبتدئين خطوة بخطوة | Senior Academy</title>', false)
            ->assertSee('<link rel="canonical" href="'.url('/blog/docker-tutorial').'">', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:image" content="'.url('/assets/blog/docker-tutorial.webp').'">', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<h2 id="s1">', false)
            ->assertSee('FROM python:3.13-slim', false)
            ->assertSee(url('/courses/devops-diploma'), false)
            ->assertDontSee('noindex', false);

        // the short articles are still plain paragraphs, with the code after the first
        $this->get('/blog/docker-image-size')->assertOk()->assertSee('FROM golang:1.23 AS build', false);

        $this->get('/blog/no-such-article')->assertNotFound();
        Article::where('slug', 'docker-tutorial')->first()->update(['is_published' => false]);
        $this->get('/blog/docker-tutorial')->assertNotFound();
    }

    public function test_every_article_opens_and_its_links_and_images_exist(): void
    {
        $articles = Article::listed()->get();
        $this->assertCount(114, $articles);
        $this->assertCount(114, $articles->pluck('published_at')->unique(), 'every article has its own date');

        $list = $this->get('/blog')->assertOk()->getContent();
        $sitemap = $this->get('/sitemap.xml')->getContent();

        foreach ($articles as $article) {
            $url = url('/blog/'.$article->slug);
            $this->assertStringContainsString('href="'.$url.'"', $list);
            $this->assertStringContainsString('<loc>'.$url.'</loc>', $sitemap);
            $this->assertFileExists(public_path($article->cover_image));

            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), $article->slug);

            preg_match_all('~\]\((/[^)#]+)\)~', (string) $article->content, $links);
            foreach (array_unique($links[1]) as $link) {
                str_starts_with($link, '/assets/')
                    ? $this->assertFileExists(public_path($link))
                    : $this->get($link)->assertOk();
            }
        }
    }

    public function test_article_text_cannot_add_markup_or_scripts(): void
    {
        $article = Article::where('slug', 'docker-tutorial')->first();
        $article->update(['content' => "Hi <script>alert(1)</script> [x](javascript:alert(2))\n\n## <b>Title</b>"]);

        $this->get('/blog/docker-tutorial')->assertOk()->assertDontSee('alert(1)</script>', false)->assertDontSee('javascript:alert', false);
    }
}
