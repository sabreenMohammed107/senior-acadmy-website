<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Verified student feedback (content/feedback.csv), plus the About page's public reviews. */
class TestimonialSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('testimonials') as $row) {
            $attributes = Arr::except($row, ['course']);
            $attributes['course_id'] = $courses[$row['course']] ?? null;

            Testimonial::updateOrCreate(['name' => $row['name'], 'text' => $row['text']], $attributes);
        }

        // the public reviews from the About page, each with its screenshot
        foreach ($this->data('verified_testimonials') as $row) {
            $attributes = Arr::except($row, ['course']) + ['is_published' => true];
            $attributes['course_id'] = $courses[$row['course']] ?? null;

            Testimonial::updateOrCreate(['screenshot' => $row['screenshot']], $attributes);
        }
    }
}
