<?php

use App\Admin\Resources;

/*
 * Admin panel modules, in sidebar order. Each class describes one table
 * (see app/Admin/Resource.php).
 */
return [
    'resources' => [
        Resources\CourseResource::class,
        Resources\CohortResource::class,
        Resources\RecordedCourseResource::class,
        Resources\CourseCategoryResource::class,

        Resources\CourseModuleResource::class,
        Resources\CourseStageResource::class,
        Resources\CourseProjectResource::class,
        Resources\CourseHighlightResource::class,
        Resources\CourseVideoResource::class,
        Resources\CoursePhaseResource::class,
        Resources\CourseLevelResource::class,
        Resources\FaqResource::class,

        Resources\PageResource::class,
        Resources\StatResource::class,
        Resources\FeatureItemResource::class,
        Resources\TimelineEventResource::class,
        Resources\TrainerResource::class,
        Resources\PastTrainerResource::class,
        Resources\ClientResource::class,
        Resources\PartnerResource::class,

        Resources\TestimonialResource::class,
        Resources\SuccessStoryResource::class,
        Resources\GalleryAlbumResource::class,
        Resources\GalleryItemResource::class,
        Resources\VideoResource::class,
        Resources\SocialPostResource::class,

        Resources\ArticleResource::class,
        Resources\JobRoleResource::class,
        Resources\JobPostResource::class,

        Resources\UserResource::class,
    ],
];
