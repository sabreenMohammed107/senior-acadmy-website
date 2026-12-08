<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Support\SiteCache;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/*
 * Stages and final project of the Professional AWS Cloud Engineer diploma (data/aws_pro_curriculum.php).
 * Replaces that course's stages and projects only, so it can be run on its own:
 *   php artisan db:seed --class=AwsProCurriculumSeeder
 * Runs after CourseSeeder, which leaves the course without stages or projects.
 */
class AwsProCurriculumSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $course = Course::where('slug', 'aws-pro')->first();
        if (! $course) {
            $this->command?->warn('Course aws-pro not found: run CourseSeeder first.');

            return;
        }

        $data = $this->data('aws_pro_curriculum');

        DB::transaction(function () use ($course, $data) {
            foreach (['stages', 'projects'] as $relation) {
                $course->{$relation}()->delete();
                $course->{$relation}()->createMany($data[$relation]);
            }
        });

        app(SiteCache::class)->flush();
    }
}
