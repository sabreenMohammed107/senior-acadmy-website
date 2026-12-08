<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the site with the content of the original static site in docs/.
     * Every seeder is safe to re-run (rows are matched and updated, not duplicated).
     */
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            PageSeeder::class,
            StatSeeder::class,
            ClientSeeder::class,
            PartnerSeeder::class,
            CourseCategorySeeder::class,
            CourseSeeder::class,
            AwsProCurriculumSeeder::class,
            DevopsWorkshopCurriculumSeeder::class,
            FaqSeeder::class,
            CohortSeeder::class,
            RecordedCourseSeeder::class,
            FeatureItemSeeder::class,
            TrainerSeeder::class,
            PastTrainerSeeder::class,
            TimelineSeeder::class,
            ArticleSeeder::class,
            VideoSeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            SuccessStorySeeder::class,
            JobRoleSeeder::class,
            JobPostSeeder::class,
            SocialPostSeeder::class,
            AdminUserSeeder::class,
        ]);

        // model events are off while seeding, so drop the settings cache by hand
        Cache::forget(Setting::CACHE_KEY);
    }
}
