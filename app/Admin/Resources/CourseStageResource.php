<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseStage;

class CourseStageResource extends Resource
{
    public static string $model = CourseStage::class;

    public static string $slug = 'course-stages';

    public static string $label = 'مراحل الدبلومة';

    public static string $singular = 'مرحلة';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'stairs';

    public static array $search = ['title'];

    public static ?string $parent = 'course_id';

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::text('title', 'المرحلة')->required()->ltr(),
            Field::text('week_label', 'الأسبوع')->ltr(),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::boolean('is_exam', 'امتحان'),
            Field::boolean('is_self_paced', 'مسجل (Self-paced)'),
            Field::lines('lectures', 'أجندة المحاضرة')->ltr()->help('في الـ DevOps Workshop: اسم مشروع الـ Live (سطر لكل مشروع)، زي ما هو مكتوب في المنهج (Modules) عشان يظهر وصفه.'),
            Field::lines('hands_on', 'Hands-on Practice')->ltr(),
            Field::textarea('lab', 'Mentor Lab', 2)->ltr()->help('في الـ DevOps Workshop: اسم المشروع المسجل (Recorded).'),
            Field::textarea('case_study', 'Case Study', 2)->ltr()->help('في الـ DevOps Workshop: اسم مشروع الـ Case Study.'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'المرحلة')->ltr(),
            Column::make('week_label', 'الأسبوع')->ltr(),
            Column::make('is_exam', 'امتحان')->boolean(),
            Column::make('course.title', 'الكورس'),
            Column::make('sort_order', 'الترتيب'),
        ];
    }

    public static function with(): array
    {
        return ['course'];
    }

    public static function filters(): array
    {
        return [
            'course_id' => ['label' => 'الكورس', 'options' => Course::orderBy('sort_order')->pluck('title', 'id')->all()],
        ];
    }
}
