<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Course pages no longer show the "اللابتوب والبيئة المطلوبة" section, so the FAQ answer that
 * pointed readers to it now carries the full laptop and environment requirements itself.
 * Only answers still worded as seeded are changed, so an answer edited in the dashboard stays.
 */
return new class extends Migration
{
    public function up(): void
    {
        $new = collect(require database_path('seeders/data/courses.php'))
            ->pluck('faqs')->flatten(1)
            ->firstWhere('question', 'محتاج لابتوب بمواصفات إيه؟')['answer'] ?? null;
        if (! $new) {
            return;
        }

        DB::table('faqs')
            ->where('question', 'محتاج لابتوب بمواصفات إيه؟')
            ->where('answer', 'like', '%التفاصيل في قسم "اللابتوب والبيئة"%')
            ->update(['answer' => $new, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
