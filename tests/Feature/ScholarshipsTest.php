<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** /scholarships: the page of the scholarships with EFE-Egypt, its switch in the settings and its form. */
class ScholarshipsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const ANSWERS = [
        'track' => 'flutter', 'name' => 'Sara Mahmoud', 'phone' => '01012345678', 'phone2' => '', 'email' => 'Sara@Example.com',
        'gender' => 'أنثى', 'birth_date' => '2002-05-04', 'address' => 'القاهرة، مدينة نصر', 'housing' => 'نعم',
        'study_status' => 'خريج', 'faculty' => 'حاسبات ومعلومات، جامعة القاهرة', 'grad_year' => 2025, 'certificate' => 'نعم',
        'job_status' => 'مش شغال (No Job)', 'why' => '', 'linkedin' => 'linkedin.com/in/sara', 'github' => 'لا يوجد',
        'page' => '/scholarships',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    /** Sends the form with its two files; $change replaces answers. */
    protected function apply(array $change = []): TestResponse
    {
        return $this->post('/forms/scholarship', $change + self::ANSWERS + [
            'id_card' => UploadedFile::fake()->image('id.jpg'),
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json']);
    }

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

    public function test_the_questions_are_in_groups_with_english_kept_in_order_and_in_the_faq_data(): void
    {
        $this->set('published', '1');

        $page = $this->get('/scholarships')->assertOk()
            ->assertSeeInOrder(['عن المنحة', 'شروط التقديم', 'التقديم والانترفيو', 'الحضور والغياب', 'التوظيف بعد المنحة', 'الكورسات المدفوعة'])
            ->assertSee('<summary><span>خريج نظم معلومات أو <bdi>BIS</bdi>، ينفع؟</span></summary>', false)
            ->assertSee('<bdi>DevOps &amp; Cloud Engineer</bdi>', false)
            ->assertSee('<a href="https://forms.gle/Sd6NCX2PTk5wa7UF7" target="_blank" rel="noopener">', false)
            ->assertSee('01038680905');

        $faq = collect($this->jsonLd($page))->firstWhere('@type', 'FAQPage');
        $this->assertCount(29, $faq['mainEntity']);
        $this->assertSame('ينفع لغير المصريين؟', $faq['mainEntity'][15]['name']);
        $this->assertSame('لأ، المنحة للمصريين بس.', $faq['mainEntity'][15]['acceptedAnswer']['text']);
    }

    /** @return list<array<string, mixed>> every JSON-LD block of the page */
    private function jsonLd(TestResponse $page): array
    {
        preg_match_all('~<script type="application/ld\+json"[^>]*>(.*?)</script>~s', $page->getContent(), $m);

        return array_map(fn (string $json) => json_decode($json, true), $m[1]);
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
        $this->travelTo('2026-12-16');
        $this->apply()->assertOk();

        $s = FormSubmission::sole();
        $this->assertSame(['scholarship', 'Sara Mahmoud', 'sara@example.com', '/scholarships'], [$s->type, $s->name, $s->email, $s->page]);
        $this->assertSame('Agentic AI Flutter Full Stack Mobile Apps', $s->data['track']);
        $this->assertSame('تقديم', $s->data['intent']);
        $this->assertSame('مش عايز اختيار تاني', $s->data['track2']);
        $this->assertSame(24, $s->data['age']);
        $this->assertSame(['https://linkedin.com/in/sara', 'لا يوجد'], [$s->data['linkedin'], $s->data['github']]);
        $this->assertSame('القاهرة، مدينة نصر', $s->details()['العنوان الحالي']);
        $this->assertArrayNotHasKey('military', $s->data);

        $this->actingAs($this->admin())->get(route('admin.inbox.index', ['type' => 'scholarship']))->assertOk()->assertSee('Sara Mahmoud');
        $this->get(route('admin.inbox.show', $s))->assertOk()->assertSee('تحميل صورة البطاقة')->assertSee('الوضع الوظيفي');
        $this->get(route('admin.settings.edit', 'scholarships'))->assertOk()->assertSee('منحة EFE-Egypt');
    }

    public function test_a_closed_track_is_not_on_the_page_and_the_form_refuses_it(): void
    {
        $this->set('published', '1');

        $this->get('/scholarships')->assertOk()
            ->assertSee('id="devops"', false)->assertSee('id="flutter"', false)->assertDontSee('id="sysadmin"', false)
            ->assertSeeInOrder(['id="devops"', '25 مكان', 'id="flutter"', '25 مكان', 'م. أمير محمد'], false)
            ->assertDontSee('سجّل اهتمامك')->assertDontSee('Laravel');
        $this->apply(['track' => 'sysadmin'])->assertStatus(422)->assertJsonValidationErrors('track');
        $this->apply(['track' => 'devops+sysadmin'])->assertStatus(422)->assertJsonValidationErrors('track');

        $this->set('open_sysadmin', '1');
        $this->get('/scholarships')->assertSee('id="sysadmin"', false);
    }

    public function test_with_every_track_closed_the_form_takes_interest_in_the_next_cohort(): void
    {
        $this->set('open_devops', '0');
        $this->set('open_flutter', '0');
        $this->apply()->assertOk();

        $this->assertSame('مهتم بالدفعة الجاية', FormSubmission::sole()->data['intent']);
    }

    public function test_both_scholarships_can_be_asked_for_with_the_first_one_preferred(): void
    {
        $this->set('published', '1');
        $this->get('/scholarships')
            ->assertSeeInOrder(['value="flutter"', 'value="devops"', 'value="devops+flutter"', 'value="flutter+devops"'], false)
            ->assertSee('value="flutter" data-name="Agentic AI Flutter Full Stack Mobile Apps" data-open="1" required checked', false)
            ->assertDontSee('value="devops" data-name="DevOps Engineer" data-open="1" required checked', false);

        $this->apply(['track' => 'flutter+devops'])->assertOk();
        $this->assertSame(['Agentic AI Flutter Full Stack Mobile Apps', 'DevOps Engineer'], array_values(array_intersect_key(FormSubmission::sole()->data, ['track' => 1, 'track2' => 1])));
    }

    public function test_the_files_are_private_and_go_with_the_request(): void
    {
        $this->apply()->assertOk();
        $s = FormSubmission::sole();
        $id = route('admin.inbox.attachment', [$s, 'id-card']);
        Storage::disk('local')->assertExists([$s->attachment, $s->id_card]);

        $this->get($id)->assertRedirect(route('admin.login'));
        $this->actingAs($this->admin())->get($id)->assertOk()->assertDownload('ID - Sara Mahmoud.jpg');
        $this->get(route('admin.inbox.attachment', $s))->assertOk()->assertDownload('CV - Sara Mahmoud.pdf');

        $s->delete();
        Storage::disk('local')->assertMissing([$s->attachment, $s->id_card]);
    }

    public function test_men_are_asked_about_the_army(): void
    {
        $this->apply(['gender' => 'ذكر'])->assertStatus(422)->assertJsonValidationErrors(['military', 'military_doc']);
        $this->apply(['gender' => 'ذكر', 'military' => 'إعفاء نهائي', 'military_doc' => 'نعم'])->assertOk();

        $this->assertSame('إعفاء نهائي', FormSubmission::sole()->data['military']);
    }

    public function test_the_questions_are_required(): void
    {
        $this->postJson('/forms/scholarship', ['track' => 'cooking', 'name' => 'Ali', 'phone' => '01012345678', 'gender' => 'x'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['track', 'email', 'birth_date', 'gender', 'address', 'housing', 'study_status', 'faculty', 'grad_year', 'certificate', 'job_status', 'linkedin', 'github', 'id_card', 'cv'])
            ->assertJsonMissingValidationErrors(['why', 'phone2', 'military']);

        $this->assertSame(0, FormSubmission::count());
    }
}
