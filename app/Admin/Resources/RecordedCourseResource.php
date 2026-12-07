<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\RecordedCourse;

class RecordedCourseResource extends Resource
{
    public static string $model = RecordedCourse::class;

    public static string $slug = 'recorded-courses';

    public static string $label = 'الكورسات المسجلة';

    public static string $singular = 'كورس مسجل';

    public static string $group = 'الكورسات';

    public static string $icon = 'play';

    public static array $search = ['name', 'subtitle'];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class),
            Field::text('name', 'الاسم')->required()->ltr(),
            Field::text('subtitle', 'الوصف'),
            Field::select('theme', 'لون الكارت', CohortResource::THEMES),
            Field::number('price', 'سعر اللايف (ج.م)')->required()->help('الخصم بيتحسب لوحده من الإعدادات.'),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الكورس')->ltr(),
            Column::make('subtitle', 'الوصف'),
            Column::make('price', 'السعر'),
            Column::make('is_active', 'ظاهر')->boolean(),
        ];
    }
}
