<?php

namespace Database\Seeders;

use App\Models\CourseCategory;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

class CourseCategorySeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        foreach ($this->data('course_categories') as $row) {
            CourseCategory::updateOrCreate(['key' => $row['key']], $row);
        }
    }
}
