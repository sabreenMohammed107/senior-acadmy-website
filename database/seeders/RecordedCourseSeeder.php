<?php

namespace Database\Seeders;

use App\Models\RecordedCourse;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Recorded courses at 20% off (SD.schedule.recorded). */
class RecordedCourseSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('schedule')['recorded'] as $row) {
            $attributes = Arr::except($row, ['course']);
            $attributes['course_id'] = $courses[$row['course']] ?? null;

            RecordedCourse::updateOrCreate(['name' => $row['name']], $attributes);
        }
    }
}
