<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Support\SiteCache;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/*
 * The 10 stages of the Professional AWS Cloud Engineer diploma (data/aws_pro_stages.php).
 * Replaces that course's stages only, so it can be run on its own:
 *   php artisan db:seed --class=AwsProStagesSeeder
 * Runs after CourseSeeder, which leaves the course without stages.
 */
class AwsProStagesSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $course = Course::where('slug', 'aws-pro')->first();
        if (! $course) {
            $this->command?->warn('Course aws-pro not found: run CourseSeeder first.');

            return;
        }

        DB::transaction(function () use ($course) {
            $course->stages()->delete();
            $course->stages()->createMany($this->data('aws_pro_stages'));
        });

        app(SiteCache::class)->flush();
    }
}
