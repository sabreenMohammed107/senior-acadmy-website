<?php

use App\Models\Course;
use App\Models\Setting;
use App\Models\SuccessStory;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * The About page no longer has a separate honor roll table: its graduates join the success stories.
 * The 17 who had no story yet are added (shown as drafts until a screenshot is added in the dashboard),
 * the unnamed Tactful AI story gets its name, Nardeen's story gets her previous job, and the honor roll
 * settings are removed. A story that already exists with the same name and company is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $courseId = Course::where('slug', 'devops-diploma')->value('id');

        foreach (require database_path('seeders/data/success_stories.php') as $row) {
            if ($row['sort_order'] < 13) {
                continue;
            }
            SuccessStory::firstOrCreate(
                ['name' => $row['name'], 'company' => $row['company']],
                collect($row)->except(['course', 'name', 'company'])->all() + ['course_id' => $courseId, 'is_published' => true],
            );
        }

        SuccessStory::where('company', 'Tactful AI')->whereNull('name')->get()
            ->each(fn (SuccessStory $s) => $s->update(['name' => 'إسراء شعبان']));
        SuccessStory::where('name', 'Nardeen Hishmat')->whereNull('before')->get()
            ->each(fn (SuccessStory $s) => $s->update(['before' => 'BSS Connects · Technical Support Engineer']));

        Setting::where('group', 'about')
            ->whereIn('key', ['hires', 'hires_eyebrow', 'hires_title', 'hires_text', 'hires_updated'])
            ->get()->each->delete();

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
