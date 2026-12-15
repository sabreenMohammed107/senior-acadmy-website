<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /scholarships: the page of the scholarships with EFE-Egypt, its switch in the settings and its form. */
class ScholarshipsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const ANSWERS = [
        'track' => 'flutter', 'name' => 'Sara Mahmoud', 'phone' => '01012345678', 'email' => 'Sara@Example.com',
        'age' => 24, 'faculty' => 'حاسبات ومعلومات', 'grad_year' => 2025, 'current_job' => 'لا أعمل', 'city' => 'القاهرة', 'military' => 'لا ينطبق (للبنات)',
        'full_time' => 'أيوه، متفرغ', 'laptop' => 'أيوه', 'level' => 'ذاكرت الأساسيات', 'consent' => '1', 'page' => '/scholarships',
    ];

    protected function set(string $key, string $value): void
    {
        Setting::where('group', 'scholarships')->where('key', $key)->firstOrFail()->update(['value' => $value]);
    }

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_it_is_off_for_visitors_until_it_is_switched_on(): void
    {
        $this->get('/scholarships')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/scholarships');
        $this->get('/')->assertOk()->assertDontSee('منحة EFE-Egypt');
        $this->actingAs(User::factory()->create(['is_admin' => false]))->get('/scholarships')->assertNotFound();

        $this->actingAs($this->admin())->get('/scholarships')->assertOk()->assertSee('noindex, follow', false);
    }

    public function test_switched_on_it_is_in_the_menu_and_the_sitemap_with_its_seo_data(): void
    {
        $this->set('published', '1');

        $this->get('/scholarships')->assertOk()
            ->assertDontSee('noindex', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"EducationalOccupationalProgram"', false)
            ->assertSee('Agentic AI Flutter Full Stack Mobile Apps')
            ->assertSee('https://wa.me/201038680905?text=', false);
        $this->get('/sitemap.xml')->assertSee('<loc>'.url('/scholarships').'</loc>', false);
        // the menu is JSON in the page (window.SITE)
        $this->get('/')->assertSee('"key":"scholarships"', false);
        // and the footer has it under the same name
        $site = app(SiteData::class)->site();
        $this->assertSame(['/scholarships', 'منحة EFE-Egypt'], [$site['footer']['tracks'][0]['url'], $site['footer']['tracks'][0]['label']]);
    }

    public function test_flutter_and_devops_take_applications_and_the_name_is_always_efe_egypt(): void
    {
        $this->set('published', '1');

        $html = $this->get('/scholarships')->assertOk()->getContent();
        $this->assertSame(2, substr_count($html, 'التقديم مفتوح دلوقتي'));
        $this->assertDoesNotMatchRegularExpression('/(?<![A-Za-z])EFE(?!-Egypt)/', $html);
    }

    public function test_the_fees_are_written_on_the_page_from_the_settings(): void
    {
        $this->set('published', '1');
        $this->set('admin_fee', '350');
        $this->set('deposit', '1500');

        $this->get('/scholarships')->assertSee('350 جنيه')->assertSee('1,500 جنيه');
    }

    public function test_an_application_is_saved_for_the_inbox(): void
    {
        $this->postJson('/forms/scholarship', self::ANSWERS)->assertOk();

        $s = FormSubmission::sole();
        $this->assertSame(['scholarship', 'Sara Mahmoud', 'sara@example.com', '/scholarships'], [$s->type, $s->name, $s->email, $s->page]);
        $this->assertSame('Agentic AI Flutter Full Stack Mobile Apps', $s->data['track']);
        $this->assertSame('تقديم', $s->data['intent']);
        $this->assertArrayNotHasKey('consent', $s->data);
        $this->assertSame('القاهرة', $s->details()['المحافظة']);

        $this->actingAs($this->admin())->get(route('admin.inbox.index', ['type' => 'scholarship']))->assertOk()->assertSee('Sara Mahmoud');
        $this->get(route('admin.inbox.show', $s))->assertOk()->assertSee('الموقف من التجنيد');
        $this->get(route('admin.settings.edit', 'scholarships'))->assertOk()->assertSee('منحة EFE-Egypt');
    }

    public function test_a_closed_track_is_not_on_the_page_and_the_form_refuses_it(): void
    {
        $this->set('published', '1');

        $this->get('/scholarships')->assertOk()
            ->assertSee('id="devops"', false)->assertSee('id="flutter"', false)->assertDontSee('id="sysadmin"', false)
            ->assertSeeInOrder(['id="devops"', '25 مكان', 'id="flutter"', '25 مكان', 'م. أمير محمد'], false)
            ->assertDontSee('سجّل اهتمامك')->assertDontSee('Laravel');
        $this->postJson('/forms/scholarship', ['track' => 'sysadmin'] + self::ANSWERS)->assertStatus(422)->assertJsonValidationErrors('track');

        $this->set('open_sysadmin', '1');
        $this->get('/scholarships')->assertSee('id="sysadmin"', false);
    }

    public function test_with_every_track_closed_the_form_takes_interest_in_the_next_cohort(): void
    {
        $this->set('open_devops', '0');
        $this->set('open_flutter', '0');
        $this->postJson('/forms/scholarship', self::ANSWERS)->assertOk();

        $this->assertSame('مهتم بالدفعة الجاية', FormSubmission::sole()->data['intent']);
    }

    public function test_the_conditions_and_the_consent_are_required(): void
    {
        $this->postJson('/forms/scholarship', ['track' => 'cooking', 'name' => 'Ali', 'phone' => '01012345678', 'city' => 'باريس'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['track', 'email', 'age', 'faculty', 'grad_year', 'current_job', 'city', 'military', 'full_time', 'laptop', 'level', 'consent']);

        $this->assertSame(0, FormSubmission::count());
    }
}
