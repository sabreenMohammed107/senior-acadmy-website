<?php

namespace Database\Seeders;

use App\Models\Video;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Home videos (SD.videos), the tech library (SD.techVideos) and student videos (content/videos.csv). */
class VideoSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('videos') as $row) {
            $attributes = Arr::except($row, ['course']);
            $attributes['course_id'] = isset($row['course']) ? ($courses[$row['course']] ?? null) : null;

            Video::updateOrCreate(['section' => $row['section'], 'title' => $row['title']], $attributes);
        }
    }
}
