<?php

namespace Database\Seeders;

use App\Models\JobRole;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/* Job roles (SD.jobRoles) and the course that prepares for each (FIT in jobs.html). */
class JobRoleSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $courses = $this->courseIds();

        foreach ($this->data('job_roles') as $row) {
            $attributes = Arr::except($row, ['course']);
            $attributes['course_id'] = $courses[$row['course']] ?? null;

            JobRole::updateOrCreate(['name' => $row['name']], $attributes);
        }
    }
}
