<?php

namespace Tests\Feature;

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
}
