<?php

namespace Database\Seeders\Concerns;

use App\Models\Course;

trait LoadsSeedData
{
    /**
     * Content exported from the static site (database/seeders/data/{name}.php).
     */
    protected function data(string $name): array
    {
        return require database_path("seeders/data/{$name}.php");
    }

    /**
     * Map of course slug => id, for linking rows to courses.
     */
    protected function courseIds(): array
    {
        return Course::pluck('id', 'slug')->all();
    }
}
