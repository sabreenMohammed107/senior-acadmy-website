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
        return collect(['/', '/courses', '/about', '/testimonials', '/blog', '/jobs', '/instructor', '/job-seeker', '/login', '/devops-diploma'])
            ->mapWithKeys(fn ($url) => [$url => [$url]])->all();
    }

    #[DataProvider('pages')]
    public function test_public_page_renders(string $url): void
    {
        $response = $this->get($url)->assertOk();

        if ($url !== '/devops-diploma') {
            $response->assertSee('window.SITE', false);
        }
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
