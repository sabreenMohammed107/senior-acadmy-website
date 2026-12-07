<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\JobRole;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/*
 * Job posts (SD.jobs). The site states these 12 are illustrative samples whose apply
 * links open a LinkedIn search, so they are flagged is_sample.
 */
class JobPostSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $roles = JobRole::pluck('id', 'name');

        foreach ($this->data('jobs') as $row) {
            $attributes = Arr::except($row, ['role']);
            $attributes['job_role_id'] = $roles[$row['role']] ?? null;

            JobPost::updateOrCreate(['slug' => $row['slug']], $attributes);
        }
    }
}
