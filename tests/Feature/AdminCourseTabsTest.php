<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseStage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** A course's parts (stages, projects, videos, ...) are edited from tabs on the course's page. */
class AdminCourseTabsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->course = Course::where('slug', 'devops-diploma')->firstOrFail();
    }

    protected function tab(string $slug): string
    {
        return '/admin/courses/'.$this->course->id.'/edit?tab='.$slug;
    }

    public function test_course_parts_are_not_in_the_sidebar_but_tabs_on_the_course(): void
    {
        $sidebar = $this->get(route('admin.dashboard'))->assertOk();
        $sidebar->assertSee(route('admin.resources.index', 'courses'), false)
            ->assertDontSee(route('admin.resources.index', 'course-stages'), false)
            ->assertDontSee(route('admin.resources.index', 'course-projects'), false)
            ->assertSee(route('admin.resources.index', 'faqs'), false); // general questions keep their page

        $this->get(route('admin.resources.edit', ['courses', $this->course->id]))->assertOk()
            ->assertSee('بيانات الكورس')
            ->assertSeeInOrder(['مراحل الدبلومة', 'المشاريع', 'الفيديوهات', 'الأسئلة الشائعة', 'الدفعات والمواعيد'])
            ->assertSee('name="title"', false); // the course's own form

        $stage = $this->course->stages()->orderBy('sort_order')->first();
        $this->get($this->tab('course-stages'))->assertOk()
            ->assertSee($stage->title)
            ->assertDontSee('name="title"', false) // the table, not the course form
            ->assertSee(e(route('admin.resources.create', ['resource' => 'course-stages', 'return' => $this->tab('course-stages'), 'course_id' => $this->course->id])), false);
    }

    public function test_the_old_scoped_list_opens_the_course_tab(): void
    {
        $this->get(route('admin.resources.index', ['course-stages', 'course_id' => $this->course->id]))
            ->assertRedirect(url($this->tab('course-stages')));
    }

    public function test_saving_and_deleting_a_part_comes_back_to_the_course_tab(): void
    {
        $stage = $this->course->stages()->first();
        $data = ['course_id' => $this->course->id, 'title' => 'Renamed Stage', 'sort_order' => 1];

        // Opened from the tab: back to the tab.
        $this->put(route('admin.resources.update', ['course-stages', $stage->id]), $data + ['_return' => $this->tab('course-stages')])
            ->assertRedirect($this->tab('course-stages'));
        $this->assertSame('Renamed Stage', $stage->fresh()->title);

        // No return given: a part still goes back to its course's tab.
        $this->put(route('admin.resources.update', ['course-stages', $stage->id]), $data)
            ->assertRedirect(url($this->tab('course-stages')));

        // Only admin pages are followed.
        foreach (['https://evil.example/x', '//evil.example', '/admin//evil.example', 'javascript:alert(1)'] as $bad) {
            $this->put(route('admin.resources.update', ['course-stages', $stage->id]), $data + ['_return' => $bad])
                ->assertRedirect(url($this->tab('course-stages')));
        }

        $this->delete(route('admin.resources.destroy', ['course-stages', $stage->id]), ['_return' => $this->tab('course-stages')])
            ->assertRedirect($this->tab('course-stages'));
        $this->assertNull(CourseStage::find($stage->id));
    }

    public function test_faqs_and_blocks_can_be_copied_from_another_course(): void
    {
        $other = Course::where('id', '!=', $this->course->id)->orderBy('id')->firstOrFail();
        $other->faqs()->delete();
        $other->highlights()->delete();
        $this->course->highlights()->delete();
        $this->course->highlights()->create(['section' => 'week', 'title' => 'Block A', 'sort_order' => 1]);
        $this->course->highlights()->create(['section' => 'after', 'title' => 'Block B', 'sort_order' => 2]);
        $other->highlights()->create(['section' => 'week', 'title' => 'Old block', 'sort_order' => 5]);
        $faqs = $this->course->faqs()->count();
        $this->course->faqs()->create(['question' => 'Q?', 'answer' => 'A.', 'sort_order' => 1, 'is_active' => true]);

        // The tab offers the courses that have some to copy.
        $page = '/admin/courses/'.$other->id.'/edit?tab=course-highlights';
        $this->get($page)->assertOk()
            ->assertSee(route('admin.resources.copy', 'course-highlights'), false)
            ->assertSee(e($this->course->title).' (2)', false);

        // Added after what the course has, in the copied order.
        $this->post(route('admin.resources.copy', 'course-highlights'), ['from' => $this->course->id, 'to' => $other->id, '_return' => $page])
            ->assertRedirect($page);
        $this->assertSame(['Old block', 'Block A', 'Block B'], $other->highlights()->orderBy('sort_order')->pluck('title')->all());
        $this->assertSame(2, $this->course->highlights()->count()); // the source is untouched

        // "replace" removes the target's own first.
        $this->post(route('admin.resources.copy', 'faqs'), ['from' => $this->course->id, 'to' => $other->id, 'replace' => 1])
            ->assertRedirect(url('/admin/courses/'.$other->id.'/edit?tab=faqs'));
        $this->assertSame($faqs + 1, $other->faqs()->count());

        // Not from itself, and only copyable parts.
        $this->post(route('admin.resources.copy', 'faqs'), ['from' => $other->id, 'to' => $other->id])->assertSessionHasErrors('from');
        $this->post(route('admin.resources.copy', 'course-stages'), ['from' => $this->course->id, 'to' => $other->id])->assertNotFound();
    }

    public function test_cohorts_keep_their_own_list(): void
    {
        $cohort = $this->course->cohorts()->first();
        $this->assertNotNull($cohort);

        // Edited from the cohorts list (no return): back to that list, as before.
        $this->get(route('admin.resources.index', 'cohorts'))->assertOk();
        $this->get(route('admin.resources.edit', ['cohorts', $cohort->id]))->assertOk()
            ->assertSee(route('admin.resources.index', ['cohorts', 'course_id' => $this->course->id]), false);
    }
}
