<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\CourseCategory;

class CourseCategoryResource extends Resource
{
    public static string $model = CourseCategory::class;

    public static string $slug = 'course-categories';

    public static string $label = 'المسارات';

    public static string $singular = 'مسار';

    public static string $group = 'الكورسات';

    public static string $icon = 'tag';

    public static array $search = ['key', 'name'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'الاسم')->required(),
            Field::text('key', 'الكود')->required()->ltr()->unique('course_categories')->rules('alpha_dash'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الاسم'),
            Column::make('key', 'الكود')->ltr(),
            Column::make('sort_order', 'الترتيب'),
        ];
    }
}
