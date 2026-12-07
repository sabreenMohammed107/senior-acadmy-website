<?php

namespace Database\Seeders;

use App\Models\Cohort;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Open, started and upcoming cohorts (SD.schedule.cohorts + SD.schedule.soon). */
class CohortSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('schedule')['cohorts'] as $row) {
            $attributes = Arr::except($row, ['course']);
            $attributes['course_id'] = $courses[$row['course']] ?? null;

            Cohort::updateOrCreate(['name' => $row['name'], 'cycle' => $row['cycle']], $attributes);
        }
    }
}
