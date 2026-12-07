<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseCategory;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/*
 * Courses and their child rows (modules, stages, phases, levels, projects, videos,
 * highlights). FAQs are seeded by FaqSeeder. Child rows are replaced on every run.
 */
class CourseSeeder extends Seeder
{
    use LoadsSeedData;

    protected const CHILDREN = ['modules', 'stages', 'phases', 'levels', 'projects', 'videos', 'highlights'];

    public function run(): void
    {
        $categories = CourseCategory::pluck('id', 'key');

        foreach ($this->data('courses') as $row) {
            $attributes = Arr::except($row, [...self::CHILDREN, 'faqs', 'category']);
            $attributes['course_category_id'] = $categories[$row['category']] ?? null;

            $course = Course::updateOrCreate(['slug' => $row['slug']], $attributes);

            foreach (self::CHILDREN as $relation) {
                $course->{$relation}()->delete();
                $course->{$relation}()->createMany($row[$relation]);
            }
        }
    }
}
