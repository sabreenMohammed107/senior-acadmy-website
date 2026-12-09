<?php

use App\Models\Course;
use App\Models\Testimonial;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * The "طلابنا" page had only 4 reviews. This adds the About page's public reviews (each with its screenshot) as
 * testimonials, keyed by screenshot so none is added twice and a review deleted later from the dashboard stays deleted.
 * It also files the workshop review under the DevOps Workshop course.
 */
return new class extends Migration
{
    public function up(): void
    {
        $courses = Course::pluck('id', 'slug')->all();

        foreach (require database_path('seeders/data/verified_testimonials.php') as $row) {
            $attributes = collect($row)->except('course')->all() + ['is_published' => true];
            $attributes['course_id'] = $courses[$row['course']] ?? null;
            Testimonial::firstOrCreate(['screenshot' => $row['screenshot']], $attributes);
        }

        if (isset($courses['devops-workshop'], $courses['devops-diploma'])) {
            Testimonial::where('name', 'متدرب في ورشة Senior DevOps')->where('course_id', $courses['devops-diploma'])
                ->update(['course_id' => $courses['devops-workshop']]);
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
