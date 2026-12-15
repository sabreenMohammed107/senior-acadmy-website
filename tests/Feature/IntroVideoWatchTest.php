<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\FormSubmission;
use App\Models\User;
use App\Models\VideoWatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** How long each visit watched a course's intro video: the reports the page sends, and the admin page. */
class IntroVideoWatchTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const VIDEO = 'abcdefghi_1';

    protected function setUp(): void
    {
        parent::setUp();
        Course::whereIn('slug', ['devops-diploma', 'aws-pro'])->update(['intro_video' => 'https://youtu.be/'.self::VIDEO]);
    }

    protected function beat(array $data = [], string $agent = 'Mozilla/5.0 (Linux; Android 14) Mobile'): TestResponse
    {
        return $this->withHeader('User-Agent', $agent)->postJson('/forms/video', [
            'visit' => 'visit-000001', 'visitor' => 'visitor-0001', 'course' => 'devops-diploma', 'video' => self::VIDEO,
            'seconds' => 0, 'seen' => 0, 'position' => 0, 'duration' => 0, 'played' => 0, 'whatsapp' => 0, 'source' => 'meta / paid', ...$data,
        ]);
    }

    public function test_a_visit_is_one_row_that_only_grows(): void
    {
        $this->beat()->assertNoContent();
        $this->assertNull(VideoWatch::sole()->played_at);

        $this->beat(['played' => 1, 'seconds' => 90, 'seen' => 80, 'position' => 85, 'duration' => 200])->assertNoContent();
        $this->beat(['played' => 1, 'seconds' => 30, 'seen' => 30, 'position' => 30, 'duration' => 200, 'whatsapp' => 1])->assertNoContent(); // late

        $w = VideoWatch::sole();
        $this->assertSame([90, 80, 85, 200, 40], [$w->seconds, $w->seen, $w->last_position, $w->duration, $w->percent()]);
        $this->assertSame(['meta / paid', 'mobile', false, false], [$w->source, $w->device, $w->completed, $w->is_staff]);
        $this->assertNotNull($w->played_at);
        $this->assertNotNull($w->whatsapp_at);

        $this->beat(['played' => 1, 'seconds' => 200, 'seen' => 185, 'position' => 200, 'duration' => 200]);
        $this->assertTrue(VideoWatch::sole()->completed);
    }

    public function test_each_course_and_each_visit_is_counted_apart(): void
    {
        $this->beat();
        $this->beat(['course' => 'aws-pro']);
        $this->beat(['visit' => 'visit-000002']);

        $this->assertSame(3, VideoWatch::count());
        $this->assertSame(1, VideoWatch::distinct()->count('visitor_no'), 'the same visitor keeps one number');
    }

    public function test_other_videos_courses_and_crawlers_are_not_saved(): void
    {
        $this->beat(['video' => 'zzzzzzzzzzz'])->assertNoContent();
        $this->beat([], 'Mozilla/5.0 (compatible; Googlebot/2.1)')->assertNoContent();
        $this->beat(['course' => 'rhcsa'])->assertUnprocessable();
        $this->beat(['visit' => '<script>'])->assertUnprocessable();
        $this->beat(['course' => 'devops-workshop'])->assertNoContent(); // it has no intro video yet

        $this->assertSame(0, VideoWatch::count());
    }

    public function test_a_form_gives_the_visitor_a_name(): void
    {
        $this->beat();
        $this->postJson('/forms/syllabus', ['name' => 'Ahmed Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'course' => 'devops-diploma', 'visitor' => 'visitor-0001'])->assertOk();
        $this->beat(['visit' => 'visit-000002']);

        $this->assertSame([FormSubmission::sole()->id], VideoWatch::pluck('form_submission_id')->unique()->values()->all());
        $this->assertArrayNotHasKey('visitor', FormSubmission::sole()->data ?? []);
    }

    public function test_the_admin_page_shows_each_video_apart(): void
    {
        $this->get('/admin/intro-videos')->assertRedirect();

        $this->beat(['played' => 1, 'seconds' => 75, 'seen' => 70, 'position' => 72, 'duration' => 200]);
        $this->beat(['visit' => 'visit-000002', 'visitor' => 'visitor-0002']);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->beat(['visit' => 'visit-000003', 'visitor' => 'visitor-0003', 'played' => 1, 'seconds' => 200, 'seen' => 200, 'position' => 200, 'duration' => 200]);

        $this->get('/admin/intro-videos/devops-diploma?days=1')->assertOk()
            ->assertViewHas('stats', fn ($s) => $s['opened'] === 2 && $s['plays'] === 1 && $s['average'] === 75.0 && $s['completed'] === 0)
            ->assertSee('1:15')->assertSee('35%')->assertSee('من 1:00 لـ 1:30')->assertSee('أدمن')->assertDontSee('ظهرله وما شغّلوش');
        $this->get('/admin/intro-videos/devops-diploma?all=1')->assertOk()->assertSee('ظهرله وما شغّلوش');
        $this->get('/admin/intro-videos/aws-pro')->assertOk()->assertViewHas('stats', fn ($s) => $s['opened'] === 0)->assertSee('مفيش مشاهدات');
        $this->get('/admin/intro-videos/devops-workshop')->assertOk()->assertSee('ملوش فيديو تعريفي');
        $this->get('/admin/intro-videos/rhcsa')->assertNotFound();
    }

    public function test_the_course_pages_know_they_are_watched(): void
    {
        $html = $this->get('/courses/devops-diploma')->assertOk()->getContent();
        $this->assertStringContainsString('"watch":true', $html);
    }
}
