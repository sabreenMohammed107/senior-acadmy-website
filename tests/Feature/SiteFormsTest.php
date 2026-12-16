<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteFormsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_booking_is_saved_with_its_course(): void
    {
        $this->postJson('/forms/enrollment', [
            'name' => 'Ahmed Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'course' => 'aws-pro',
            'mode' => 'live', 'cohort' => 'دفعة مارس', 'page' => '/courses#aws-pro',
        ])->assertOk();

        $s = FormSubmission::sole();
        $this->assertSame('enrollment', $s->type);
        $this->assertSame('aws-pro', $s->course->slug);
        $this->assertSame('new', $s->status);
        $this->assertSame('/courses#aws-pro', $s->page);
        $this->assertFalse($s->data['returning']);
    }

    public function test_every_lead_form_needs_study_and_current_job(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);

        foreach (['enrollment', 'syllabus', 'call', 'job_seeker', 'waitlist'] as $type) {
            $this->postJson('/forms/'.$type, ['name' => 'Ahmed', 'phone' => '01012345678', 'course' => 'aws-pro'])
                ->assertStatus(422)->assertJsonValidationErrors(['study', 'current_job']);
        }
        $this->postJson('/forms/instructor', ['name' => 'Ahmed', 'phone' => '01012345678'])
            ->assertStatus(422)->assertJsonValidationErrors(['study', 'title']);
        $this->postJson('/forms/testimonial', ['name' => 'Ahmed', 'course' => 'aws-pro'])
            ->assertStatus(422)->assertJsonValidationErrors(['study', 'job']);

        $this->postJson('/forms/syllabus', ['name' => 'Ahmed', 'phone' => '01012345678', 'course' => 'aws-pro', 'study' => 'تجارة عين شمس', 'current_job' => 'لا أعمل'])
            ->assertOk();
        $data = FormSubmission::sole()->data;
        $this->assertSame('تجارة عين شمس', $data['study']);
        $this->assertSame('لا أعمل', $data['current_job']);
    }

    public function test_returning_student_needs_old_details(): void
    {
        $this->postJson('/forms/enrollment', ['name' => 'Ahmed', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'course' => 'aws-pro', 'returning' => 'on'])
            ->assertStatus(422)->assertJsonValidationErrors(['old_name', 'old_phone']);
    }

    public function test_job_seeker_cv_is_stored_privately_and_admin_can_download_it(): void
    {
        Storage::fake('local');

        $this->post('/forms/job_seeker', [
            'name' => 'Mona Samir', 'phone' => '01112223334', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'email' => 'Mona@Example.com', 'role' => 'SRE',
            'skills' => ['Linux', 'AWS'], 'work_modes' => ['Remote'], 'student' => 'on',
            'cv' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk();

        $s = FormSubmission::sole();
        $this->assertSame('mona@example.com', $s->email);
        $this->assertSame(['Linux', 'AWS'], $s->data['skills']);
        $this->assertTrue($s->data['student']);
        Storage::disk('local')->assertExists($s->attachment);

        // Only admins get the file.
        $this->get(route('admin.inbox.attachment', $s))->assertRedirect(route('admin.login'));
        $this->actingAs($this->admin())->get(route('admin.inbox.attachment', $s))->assertOk()->assertDownload();

        // Deleting the request deletes the file too.
        $this->delete(route('admin.inbox.destroy', $s))->assertRedirect();
        Storage::disk('local')->assertMissing($s->attachment);
    }

    public function test_cv_must_be_a_document(): void
    {
        $this->post('/forms/instructor', [
            'name' => 'X', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'email' => 'x@example.com', 'title' => 'DevOps', 'years' => '4 – 7 سنين',
            'topics' => ['Linux'], 'cv' => UploadedFile::fake()->create('cv.exe', 10),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors('cv');
    }

    public function test_instructor_can_name_a_topic_under_others_instead_of_ticking_one(): void
    {
        Storage::fake('local');
        $form = [
            'name' => 'X', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'email' => 'x@example.com', 'title' => 'DevOps', 'years' => '4 – 7 سنين',
            'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
        ];

        $this->post('/forms/instructor', $form, ['Accept' => 'application/json'])
            ->assertStatus(422)->assertJsonValidationErrors('topics');

        $this->post('/forms/instructor', $form + ['topics_other' => 'OpenShift, Jenkins'], ['Accept' => 'application/json'])->assertOk();

        $this->assertSame('OpenShift, Jenkins', FormSubmission::sole()->details()['مجالات تانية']);
    }

    public function test_instructor_topics_are_the_short_list(): void
    {
        $this->assertSame(['Linux', 'DevOps', 'CKA', 'AWS', 'Azure', 'GCP', 'Python'], setting('forms.instructor_topics'));
    }

    public function test_unknown_form_type_is_not_found(): void
    {
        $this->postJson('/forms/hack', ['name' => 'x'])->assertNotFound();
    }

    public function test_bots_filling_the_hidden_field_are_ignored(): void
    {
        $this->postJson('/forms/call', ['name' => 'bot', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'website' => 'http://spam.example'])->assertOk();

        $this->assertSame(0, FormSubmission::count());
    }

    public function test_pages_outside_the_site_are_not_kept(): void
    {
        $this->postJson('/forms/call', ['name' => 'Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'page' => 'javascript:alert(1)'])->assertOk();

        $this->assertNull(FormSubmission::sole()->page);
    }

    public function test_the_source_of_a_request_is_kept_and_shown_to_the_admin(): void
    {
        $this->postJson('/forms/enrollment', [
            'name' => 'Nour', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'course' => 'devops-diploma', 'source' => " google / cpc /\n search-courses ",
        ])->assertOk();

        $s = FormSubmission::sole();
        $this->assertSame('google / cpc / search-courses', $s->data['source']);

        $this->actingAs($this->admin());
        $this->get(route('admin.inbox.show', $s))->assertOk()->assertSeeInOrder(['جاي منين', 'google / cpc / search-courses']);
        $this->get(route('admin.inbox.index', ['type' => 'enrollment']))->assertOk()->assertSeeInOrder(['جاي منين', 'google / cpc / search-courses']);
        $sheet = $this->sheet($this->get(route('admin.inbox.export'))->assertOk());
        $this->assertStringContainsString('جاي منين', $sheet);
        $this->assertStringContainsString('google / cpc / search-courses', $sheet);
    }

    public function test_the_admin_can_filter_requests_by_source(): void
    {
        foreach (['Gad' => 'google / cpc / search-courses', 'Meta' => 'meta / paid / web-leads-dec26', 'Direct' => null] as $name => $source) {
            $this->postJson('/forms/call', array_filter(['name' => $name, 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'source' => $source]))->assertOk();
        }

        $this->actingAs($this->admin());
        $this->get(route('admin.inbox.index'))->assertOk()->assertSee(['إعلانات Google', 'إعلانات Meta', 'مباشر أو مش معروف']);
        $this->get(route('admin.inbox.index', ['source' => 'google_ads']))->assertOk()->assertSee('Gad')->assertDontSee('Meta</a>', false)->assertSee('1 طلب');
        $this->get(route('admin.inbox.index', ['source' => 'meta_ads', 'type' => 'call']))->assertOk()->assertSee('1 طلب');
        $this->get(route('admin.inbox.index', ['source' => 'direct']))->assertOk()->assertSee('1 طلب');
        $this->get(route('admin.inbox.index', ['source' => 'search']))->assertOk()->assertSee('مفيش طلبات بالفلاتر دي.');
        $this->assertStringContainsString('إعلانات Google', $this->sheet($this->get(route('admin.inbox.export', ['source' => 'google_ads']))->assertOk()));
    }

    public function test_a_bad_source_never_stops_a_request(): void
    {
        foreach ([['x'], '', "\x00 ", str_repeat('ا', 400)] as $source) {
            $this->postJson('/forms/call', ['name' => 'Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'source' => $source])->assertOk();
        }

        [$array, $empty, $control, $long] = FormSubmission::orderBy('id')->get()->all();
        $this->assertArrayNotHasKey('source', $array->data);
        $this->assertArrayNotHasKey('source', $empty->data);
        $this->assertArrayNotHasKey('source', $control->data);
        $this->assertSame(120, mb_strlen($long->data['source']));
    }

    public function test_newsletter_subscribing_again_merges_topics(): void
    {
        $this->postJson('/forms/newsletter', ['email' => 'Sara@Example.com', 'topics' => ['news'], 'source' => 'footer'])->assertOk();
        $this->postJson('/forms/newsletter', ['email' => 'sara@example.com', 'topics' => ['jobs'], 'role' => 'SRE', 'source' => 'jobs-feed'])->assertOk();

        $sub = NewsletterSubscriber::sole();
        $this->assertSame(['news', 'jobs'], $sub->topics);
        $this->assertSame(['SRE'], $sub->job_roles);
        $this->assertSame('footer', $sub->source);
    }

    public function test_newsletter_rejects_unknown_topics(): void
    {
        $this->postJson('/forms/newsletter', ['email' => 'a@example.com', 'topics' => ['casino']])
            ->assertStatus(422)->assertJsonValidationErrors('topics.0');
    }

    public function test_forms_are_rate_limited(): void
    {
        foreach (range(1, 6) as $i) {
            $this->postJson('/forms/call', ['name' => 'Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل'])->assertOk();
        }
        $this->postJson('/forms/call', ['name' => 'Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل'])->assertStatus(429);
    }

    public function test_admin_sees_requests_and_subscribers_and_can_export(): void
    {
        $this->postJson('/forms/testimonial', ['name' => 'Omar', 'course' => 'rhcsa', 'study' => 'هندسة القاهرة', 'job' => 'لا أعمل', 'text' => str_repeat('كورس ممتاز جدا ', 3), 'consent' => 'on'])->assertOk();
        $this->postJson('/forms/newsletter', ['email' => 'omar@example.com', 'topics' => ['courses']])->assertOk();
        $s = FormSubmission::sole();

        $this->actingAs($this->admin());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Omar');
        $this->get(route('admin.inbox.index'))->assertOk()->assertSee('Omar')->assertSee('رأي طالب');
        $this->get(route('admin.inbox.show', $s))->assertOk()->assertSee('كورس ممتاز جدا');
        $this->put(route('admin.inbox.update', $s), ['status' => 'done', 'notes' => 'اتنشر'])->assertRedirect();
        $this->assertSame('done', $s->fresh()->status);

        $sheet = $this->sheet($this->get(route('admin.inbox.export', ['type' => 'testimonial']))->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
        $this->assertStringContainsString('Omar', $sheet);

        $this->get(route('admin.subscribers.index'))->assertOk()->assertSee('omar@example.com');
        $this->assertStringContainsString('omar@example.com', $this->sheet($this->get(route('admin.subscribers.export'))));
    }

    public function test_admin_marks_a_request_read_and_unread(): void
    {
        $make = fn (string $name) => FormSubmission::create(['type' => 'call', 'name' => $name, 'phone' => '01012345678'])->fresh();
        [$a, $b] = [$make('Ali'), $make('Badr')];

        $this->patch(route('admin.inbox.read', $a), ['read' => 1])->assertRedirect(route('admin.login'));
        $this->assertNull($a->fresh()->read_at);

        $this->actingAs($this->admin());
        $this->get(route('admin.inbox.index'))->assertOk()->assertSee('2 غير مقروء');
        $this->patch(route('admin.inbox.read', $a), ['read' => 1])->assertRedirect();
        $this->assertNotNull($a->fresh()->read_at);
        $this->assertSame('new', $a->fresh()->status, 'reading does not touch the follow-up status');
        $this->get(route('admin.inbox.index'))->assertSee('1 غير مقروء');
        $this->get(route('admin.inbox.show', $b))->assertOk();
        $this->assertNull($b->fresh()->read_at, 'opening a request leaves it as the admin set it');

        $this->patch(route('admin.inbox.read', $a), ['read' => 0])->assertRedirect();
        $this->assertNull($a->fresh()->read_at);
        $this->put(route('admin.inbox.update', $b), ['status' => 'in_progress'])->assertRedirect();
        $this->assertNotNull($b->fresh()->read_at);
    }

    public function test_waitlist_is_saved_and_listed_with_a_column_per_field(): void
    {
        $this->postJson('/forms/waitlist', ['name' => 'Hana', 'phone' => '01012345678'])
            ->assertStatus(422)->assertJsonValidationErrors('study');

        $this->postJson('/forms/waitlist', [
            'name' => 'Hana Adel', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'Support',
            'experience' => 'Linux أساسيات', 'interests' => ['DevOps Engineer Diploma', 'AWS Cloud Professional'], 'message' => 'يفضل الجمعة',
        ])->assertOk();

        $s = FormSubmission::sole();
        $this->assertSame('waitlist', $s->type);
        $this->assertSame(['DevOps Engineer Diploma', 'AWS Cloud Professional'], $s->data['interests']);

        $this->actingAs($this->admin())->get(route('admin.inbox.index', ['type' => 'waitlist']))->assertOk()
            ->assertSeeInOrder(['الدراسة', 'الوظيفة الحالية', 'المعرفة السابقة بالمجال', 'مهتم بكورسات', 'ملاحظات'])
            ->assertSeeInOrder(['Hana Adel', 'هندسة القاهرة', 'Support', 'Linux أساسيات', 'DevOps Engineer Diploma، AWS Cloud Professional', 'يفضل الجمعة']);
    }

    public function test_site_starts_in_light_mode_and_the_schedule_form_is_on_the_site(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<html lang="ar" dir="rtl" data-mode="light">', false)
            ->assertSee('id="skdForm" type="button"', false)
            ->assertSee('<div class="loader" id="loader">', false) // drawn with the page, not later by app.js
            ->assertDontSee('forms.gle');
    }

    public function test_excel_export_keeps_text_as_text_and_dates_as_dates(): void
    {
        $this->travelTo('2026-12-07 10:30:00'); // UTC; 12:30 in Cairo
        $this->postJson('/forms/call', ['name' => '=HYPERLINK("http://evil.example")', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل'])->assertOk();

        $response = $this->actingAs($this->admin())->get(route('admin.inbox.export'))->assertOk();
        $this->assertStringEndsWith('.xlsx"', $response->headers->get('Content-Disposition'));
        $sheet = $this->sheet($response);

        // Visitor text is stored as text, never as a formula.
        $this->assertStringNotContainsString('<f>', $sheet);
        $this->assertStringContainsString('=HYPERLINK(&quot;http://evil.example&quot;)', $sheet);
        // The phone keeps its leading 0.
        $this->assertStringContainsString('<t xml:space="preserve">01012345678</t>', $sheet);
        // The date is an Excel date in Cairo time (46363 = 2026-12-07, 0.520833 = 12:30), with a date format.
        $this->assertStringContainsString('s="2"><v>46363.520833</v>', $sheet);
        // Columns are sized, so dates never show as "########".
        $this->assertStringContainsString('<col min="2" max="2" width="19" customWidth="1"/>', $sheet);
    }

    /** The worksheet XML inside a downloaded .xlsx, after checking the file opens. */
    protected function sheet(\Illuminate\Testing\TestResponse $response): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        file_put_contents($path, $response->getContent());
        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($path, \ZipArchive::CHECKCONS) === true, 'not a valid xlsx file');
        foreach (['[Content_Types].xml', '_rels/.rels', 'xl/workbook.xml', 'xl/_rels/workbook.xml.rels', 'xl/styles.xml'] as $part) {
            $this->assertNotFalse(simplexml_load_string((string) $zip->getFromName($part)), $part.' missing or broken');
        }
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        unlink($path);
        $this->assertNotFalse(simplexml_load_string($sheet), 'sheet XML is broken');

        return $sheet;
    }
}
