<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseModule;

class CourseModuleResource extends Resource
{
    /** Kinds of project (the DevOps Workshop's stages mix the three). */
    public const KINDS = ['lecture' => 'محاضرة Live', 'recorded' => 'مشروع مسجل', 'case_study' => 'Case Study'];

    public static string $model = CourseModule::class;

    public static string $slug = 'course-modules';

    public static string $label = 'محتوى الكورسات';

    public static string $singular = 'محتوى';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'list';

    public static array $search = ['title'];

    public static ?string $parent = 'course_id';

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::text('title', 'العنوان')->required()->wide(),
            Field::textarea('body', 'الشرح', 3),
            Field::textarea('lab', 'الـ Lab', 2),
            Field::select('kind', 'نوع المشروع', self::KINDS)->help('لمشاريع الـ DevOps Workshop: بيظهر كـ tag جنب اسم المشروع في المرحلة.'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'العنوان'),
            Column::make('kind', 'النوع')->badge(self::KINDS),
            Column::make('body', 'الشرح')->limit(60),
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
