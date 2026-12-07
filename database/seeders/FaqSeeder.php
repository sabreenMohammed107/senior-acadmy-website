<?php

namespace Database\Seeders;

use App\Models\Faq;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

/* Course FAQs (the diploma page FAQ in docs/assets/data.js). */
class FaqSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('courses') as $course) {
            foreach ($course['faqs'] as $faq) {
                Faq::updateOrCreate(
                    ['course_id' => $courses[$course['slug']], 'question' => $faq['question']],
                    ['answer' => $faq['answer'], 'sort_order' => $faq['sort_order']],
                );
            }
        }
    }
}
