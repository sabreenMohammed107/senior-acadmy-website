<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Each section of the course form can be filled from another course, unsaved until the form is. */
class AdminCopyFieldsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_each_section_offers_the_other_courses(): void
    {
        $course = Course::where('slug', 'devops-diploma')->firstOrFail();
        $other = Course::whereKeyNot($course->id)->firstOrFail();

        $page = $this->get(route('admin.resources.edit', ['courses', $course->id]))->assertOk();
        $page->assertSee('نسخ من كورس تاني')
            ->assertSee('<option value="'.$other->id.'">', false)
            ->assertDontSee('<option value="'.$course->id.'">'.e($course->title), false)
            ->assertSee('data-copy-field value="audience"', false)
            ->assertDontSee('data-copy-field value="slug"', false) // unique
            ->assertDontSee('data-copy-field value="syllabus_pdf"', false) // an upload
            ->assertSee('data-copy-except="'.$course->id.'"', false);

        // Every field has its own menu too, the same courses in it.
        $html = $page->getContent();
        $this->assertSame(
            substr_count($html, 'data-copy-field value='),
            substr_count($html, '<details data-copy-one'),
        );
        $this->assertStringContainsString('data-copy-pick="'.$other->id.'"', $html);
        $this->assertStringNotContainsString('data-copy-pick="'.$course->id.'"', $html);

        // A new course can start from another one too.
        $this->get(route('admin.resources.create', 'courses'))->assertOk()->assertSee('نسخ من كورس تاني');
    }

    public function test_copied_fields_come_back_as_form_inputs_and_nothing_is_saved(): void
    {
        $course = Course::where('slug', 'devops-diploma')->firstOrFail();
        $source = Course::whereKeyNot($course->id)->whereNotNull('audience')->firstOrFail();
        $before = $course->fresh()->toArray();

        $res = $this->getJson(route('admin.resources.copy-fields', [
            'courses', 'from' => $source->id, 'except' => $course->id, 'fields' => ['title_en', 'audience', 'slug', 'syllabus_pdf'],
        ]))->assertOk()->assertJsonPath('title', $source->title);

        $fields = $res->json('fields');
        $this->assertSame(['title_en', 'audience'], array_keys($fields));
        $this->assertStringContainsString('data-field="audience"', $fields['audience']);
        $this->assertStringContainsString(e(implode("\n", $source->audience)), $fields['audience']);
        $this->assertStringContainsString('value="'.e($source->title_en).'"', $fields['title_en']);
        // The copied field keeps its own menu, without the course being edited.
        $this->assertStringContainsString('data-copy-pick="'.$source->id.'"', $fields['audience']);
        $this->assertStringNotContainsString('data-copy-pick="'.$course->id.'"', $fields['audience']);
        $this->assertEquals($before, $course->fresh()->toArray());
    }

    public function test_resources_without_it_refuse(): void
    {
        $this->getJson(route('admin.resources.copy-fields', ['faqs', 'from' => 1, 'fields' => ['question']]))->assertNotFound();
    }
}
