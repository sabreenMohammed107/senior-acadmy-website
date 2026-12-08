<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * The DevOps Workshop page showed its "هتطلع قادر على إيه" heading with no points under it.
 * Fills the 10 points from the seed data, only where the dashboard has not set any yet.
 */
return new class extends Migration
{
    public function up(): void
    {
        $course = collect(require database_path('seeders/data/courses.php'))->firstWhere('slug', 'devops-workshop');
        if (! $course || empty($course['page_outcomes'])) {
            return;
        }

        DB::table('courses')
            ->where('slug', 'devops-workshop')
            ->where(fn ($q) => $q->whereNull('page_outcomes')->orWhere('page_outcomes', '[]')->orWhere('page_outcomes', ''))
            ->update(['page_outcomes' => json_encode($course['page_outcomes'], JSON_UNESCAPED_UNICODE)]);
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
