<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Stat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SiteCacheTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_pages_come_from_the_cache_until_content_is_edited(): void
    {
        Page::where('key', 'courses')->first()->update(['hero_title' => 'Title A']);
        $this->get('/courses')->assertOk()->assertSee('Title A', false);

        // A change that skips the models (and so the cache) does not show: the page is cached.
        DB::table('pages')->where('key', 'courses')->update(['hero_title' => 'Title B']);
        $this->get('/courses')->assertOk()->assertSee('Title A', false)->assertDontSee('Title B', false);

        // A visitor sending a form does not empty the cache...
        $this->postJson('/forms/call', ['name' => 'Ali', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل'])->assertOk();
        $this->get('/courses')->assertSee('Title A', false);

        // ...an edit from the admin does, and shows at once.
        Page::where('key', 'courses')->first()->update(['hero_title' => 'Title C']);
        $this->get('/courses')->assertOk()->assertSee('Title C', false);
    }

    public function test_edits_to_courses_settings_and_numbers_show_at_once(): void
    {
        $this->get('/')->assertOk();

        Course::where('slug', 'devops-diploma')->first()->update(['title_en' => 'DevOps Cached Check']);
        Setting::where('group', 'general')->where('key', 'tagline')->first()->update(['value' => 'Tagline Cached Check']);
        $stat = Stat::where('group', 'home_hero')->orderBy('sort_order')->first();
        $stat->update(['label' => 'Stat Cached Check']);

        $this->get('/')->assertOk()
            ->assertSee('DevOps Cached Check', false)   // window.SD and the markup
            ->assertSee('Tagline Cached Check', false)  // window.SITE
            ->assertSee('Stat Cached Check', false);    // stats() in the hero

        $stat->delete();
        $this->get('/')->assertDontSee('Stat Cached Check', false);
    }

    public function test_the_home_pipeline_section_comes_from_the_diploma(): void
    {
        $this->get('/')->assertOk()->assertSee('Pipeline #2026', false)->assertSee('"projectsStage":16', false);

        Course::where('slug', 'devops-diploma')->first()->update([
            'pipeline_title' => 'Pipeline #2027',
            'pipeline_parts' => [['Start', 'البداية', 10], ['Finish', 'النهاية', 9]],
            'pipeline_perks' => [['award', 'Perk Cached Check']],
        ]);

        $this->get('/')->assertOk()
            ->assertSee('Pipeline #2027', false)
            ->assertSee('"parts":[["Start",', false)
            ->assertSee('Perk Cached Check', false);
    }

    public function test_the_course_projects_heading_comes_from_the_course(): void
    {
        $this->get('/courses')->assertOk()->assertDontSee('"projectsTitle"', false);

        Course::where('slug', 'devops-diploma')->first()->update([
            'projects_title' => 'مشاريع {n} Heading Check',
            'projects_subtitle' => 'Sub Line Check',
        ]);

        $this->get('/courses')->assertOk()
            ->assertSee('"projectsTitle":"', false)
            ->assertSee('Heading Check', false)
            ->assertSee('"projectsSub":"Sub Line Check"', false);
    }

    public function test_database_text_cannot_end_the_data_script(): void
    {
        Setting::where('group', 'general')->where('key', 'tagline')->first()
            ->update(['value' => '</script><img src=x onerror=alert(1)>']);

        $this->get('/')->assertOk()
            ->assertDontSee('</script><img', false)
            ->assertSee(trim(json_encode('</script><img', JSON_HEX_TAG), '"'), false); // escaped as @json does
    }
}
