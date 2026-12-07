<?php

namespace Database\Seeders;

use App\Models\SuccessStory;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Graduates who got hired (content/hires.csv). */
class SuccessStorySeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('success_stories') as $row) {
            $attributes = Arr::except($row, ['course']);
            $attributes['course_id'] = $courses[$row['course']] ?? null;

            SuccessStory::updateOrCreate(
                ['name' => $row['name'], 'title' => $row['title'], 'company' => $row['company']],
                $attributes,
            );
        }
    }
}
