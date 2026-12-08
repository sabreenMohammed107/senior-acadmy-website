<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Support\SiteCache;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/*
 * The 25 projects of the DevOps Workshop in their 8 stages (data/devops_workshop_curriculum.php).
 *   modules: the 25 projects, in stage order, each with its kind (lecture, recorded, case_study).
 *   stages:  one row per stage: its Live project(s) as the lecture agenda, its recorded project
 *            as the lab and its case study as the case study (titles; the page takes each
 *            project's description from the module with the same title).
 * Replaces that course's modules, stages and phases only, so it can be run on its own:
 *   php artisan db:seed --class=DevopsWorkshopCurriculumSeeder
 * Runs after CourseSeeder, which leaves the course without modules, stages or phases.
 */
class DevopsWorkshopCurriculumSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $course = Course::where('slug', 'devops-workshop')->first();
        if (! $course) {
            $this->command?->warn('Course devops-workshop not found: run CourseSeeder first.');

            return;
        }

        ['projects' => $projects, 'stages' => $stages] = $this->data('devops_workshop_curriculum');

        $modules = $rows = [];
        foreach ($stages as $i => [$title, $icon, $goal, $numbers]) {
            $of = fn (string $kind) => array_values(array_map(
                fn ($n) => $projects[$n]['title'],
                array_filter($numbers, fn ($n) => $projects[$n]['kind'] === $kind),
            ));
            $rows[] = [
                'title' => $title,
                'week_label' => sprintf('Stage %02d', $i + 1),
                'icon' => $icon,
                'lectures' => $of('lecture'),
                'hands_on' => null,
                'lab' => $of('recorded')[0] ?? null,
                'case_study' => $of('case_study')[0] ?? null,
                'is_exam' => false,
                'is_self_paced' => false,
                'sort_order' => $i + 1,
            ];
            foreach ($numbers as $n) {
                $modules[] = $projects[$n] + ['lab' => null, 'sort_order' => count($modules) + 1];
            }
        }

        if (count($modules) !== count($projects)) {
            throw new \RuntimeException('Every DevOps Workshop project must be in exactly one stage.');
        }

        DB::transaction(function () use ($course, $modules, $rows) {
            $course->modules()->delete();
            $course->modules()->createMany($modules);
            $course->stages()->delete();
            $course->stages()->createMany($rows);
            $course->phases()->delete();
        });

        app(SiteCache::class)->flush();
    }
}
