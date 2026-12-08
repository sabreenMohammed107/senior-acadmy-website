<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Saving a form opened before someone else changed the record must not write the old values back. */
class AdminStaleFormTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    /** The form as the browser would send it: every input with the value it was rendered with. */
    protected function openForm(Course $course): array
    {
        $html = $this->get(route('admin.resources.edit', ['courses', $course->id]))->assertOk()->getContent();
        preg_match('/name="_versions" value="([^"]+)"/', $html, $m);
        $this->assertNotEmpty($m, 'the form carries the fingerprints of its fields');

        $form = ['_versions' => html_entity_decode($m[1])];
        foreach (\App\Admin\Resources\CourseResource::fields() as $f) {
            if (in_array($f->type, ['image', 'file'])) {
                continue;
            }
            $value = $f->formValue($course);
            $form[$f->name] = $f->type === 'boolean' ? (int) $value : $value;
        }

        return $form;
    }

    public function test_a_change_made_after_the_form_opened_is_kept(): void
    {
        $course = Course::where('slug', 'devops-workshop')->firstOrFail();
        $form = $this->openForm($course);

        // Someone else fills the points while the form is open (here, a migration that skips updated_at).
        DB::table('courses')->where('id', $course->id)->update(['page_outcomes' => json_encode(['نقطة جديدة'], JSON_UNESCAPED_UNICODE)]);

        $form['seats'] = 99;
        $this->put(route('admin.resources.update', ['courses', $course->id]), $form)
            ->assertRedirect()
            ->assertSessionHas('error', fn ($m) => str_contains($m, 'هتطلع قادر على إيه'))
            ->assertSessionHasInput('seats', 99)
            ->assertSessionMissing('_old_input.page_outcomes');

        $fresh = $course->fresh();
        $this->assertSame(['نقطة جديدة'], $fresh->page_outcomes);
        $this->assertNotSame(99, $fresh->seats, 'nothing is saved');

        // Opened again, the form saves.
        $form = $this->openForm($fresh);
        $form['seats'] = 99;
        $this->put(route('admin.resources.update', ['courses', $course->id]), $form)->assertSessionHasNoErrors()->assertSessionMissing('error');
        $this->assertSame(99, $course->fresh()->seats);
        $this->assertSame(['نقطة جديدة'], $course->fresh()->page_outcomes);
    }

    public function test_a_form_opened_before_the_check_still_saves(): void
    {
        $course = Course::where('slug', 'devops-workshop')->firstOrFail();
        $form = $this->openForm($course);
        unset($form['_versions']);
        $form['seats'] = 77;

        $this->put(route('admin.resources.update', ['courses', $course->id]), $form)->assertSessionMissing('error');
        $this->assertSame(77, $course->fresh()->seats);
    }
}
