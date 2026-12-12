<?php

namespace Tests\Feature;

use App\Models\Cohort;
use App\Models\Course;
use App\Support\CourseText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** What crawlers that do not run scripts (most AI engines') read on the course pages. */
class CourseTextTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** The page's text without its scripts and styles. */
    protected function text(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();
        $html = preg_replace('#<(script|style|noscript)\b.*?</\1>#su', ' ', $html);

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES)));
    }

    protected function schema(string $url): array
    {
        preg_match('#<script type="application/ld\+json" id="courseLd">(.*?)</script>#s', $this->get($url)->getContent(), $m);

        return json_decode($m[1], true);
    }

    public function test_every_course_page_carries_its_content_without_scripts(): void
    {
        foreach (Course::where('is_active', true)->with(['stages', 'modules', 'faqs'])->get() as $course) {
            $text = $this->text('/courses/'.$course->slug);
            $flat = fn (string $s) => trim(preg_replace('/\s+/u', ' ', $s));

            $this->assertStringContainsString($flat($course->title), $text);
            $last = ($course->stages->last() ?? $course->modules->last())?->title;
            $this->assertStringContainsString($flat((string) $last), $text, $course->slug.': the last part of the curriculum');
            foreach ($course->faqs->where('is_active', true) as $faq) {
                $this->assertStringContainsString($flat($faq->answer), $text);
            }
        }
    }

    public function test_price_and_cohort_follow_the_schedule(): void
    {
        $course = Course::firstWhere('slug', 'aws-pro');
        Cohort::where('course_id', $course->id)->delete();
        Carbon::setTestNow('2027-01-01 12:00:00');
        Cohort::create(['course_id' => $course->id, 'name' => 'AWS', 'cycle' => '77', 'start_date' => '2027-01-08', 'day' => 'الجمعة', 'time' => '6 م',
            'mode' => 'Online', 'instructor' => 'م. تجربة', 'price' => 9750, 'status' => 'open', 'is_active' => true]);

        $text = $this->text('/courses/aws-pro');
        $this->assertStringContainsString('9,750 ج.م', $text);
        $this->assertStringContainsString('م. تجربة', $text);
        $this->assertStringContainsString('Cycle 77: متاح للحجز · '.CourseText::date('2027-01-08'), $text);
        $ld = $this->schema('/courses/aws-pro');
        $this->assertSame(9750, $ld['offers']['price']);
        $this->assertSame('2027-01-08', $ld['hasCourseInstance'][0]['startDate']);
        $this->assertStringContainsString(CourseText::date('2027-01-08'), $this->text('/courses'));

        // the cohort started: no longer offered as upcoming, with nothing edited in between
        Carbon::setTestNow('2027-01-09 12:00:00');
        $this->assertStringContainsString('Cycle 77: بدأت والاشتراك متاح', $this->text('/courses/aws-pro'));
        $this->assertArrayNotHasKey('hasCourseInstance', $this->schema('/courses/aws-pro'));
        Carbon::setTestNow();
    }

    public function test_the_courses_page_links_every_program(): void
    {
        $html = $this->get('/courses')->assertOk()->getContent();
        foreach (Course::where('is_active', true)->whereNotNull('program_key')->pluck('slug') as $slug) {
            $this->assertStringContainsString('<a class="cx-pk" href="/courses/'.$slug.'">', $html);
        }
    }
}
