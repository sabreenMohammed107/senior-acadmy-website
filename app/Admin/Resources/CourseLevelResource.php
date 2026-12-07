<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseLevel;

class CourseLevelResource extends Resource
{
    public static string $model = CourseLevel::class;

    public static string $slug = 'course-levels';

    public static string $label = 'مستويات الكورسات';

    public static string $singular = 'مستوى';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'bars';

    public static array $search = ['code', 'title'];

    public static ?string $parent = 'course_id';

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::text('code', 'الكود')->required()->ltr(),
            Field::text('title', 'العنوان')->required()->ltr(),
            Field::textarea('description', 'الوصف', 3),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('code', 'الكود')->ltr(),
            Column::make('title', 'العنوان')->ltr(),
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
