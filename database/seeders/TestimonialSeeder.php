<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Verified student feedback (content/feedback.csv). */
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
    }
}
