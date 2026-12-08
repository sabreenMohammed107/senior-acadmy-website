<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\SuccessStory;

class SuccessStoryResource extends Resource
{
    public static string $model = SuccessStory::class;

    public static string $slug = 'success-stories';

    public static string $label = 'قصص النجاح';

    public static string $singular = 'قصة نجاح';

    public static string $group = 'آراء ونجاحات';

    public static string $icon = 'trophy';

    public static array $search = ['name', 'title', 'company'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'اسم الخريج')->section('الخريج'),
            Field::text('title', 'المسمى الوظيفي')->required()->ltr(),
            Field::text('company', 'الشركة')->required()->ltr(),
            Field::belongsTo('course_id', 'الكورس', Course::class),
            Field::url('linkedin', 'LinkedIn'),
            Field::image('proof', 'الإثبات (screenshot من LinkedIn)', 'proof')->help('القصة بتظهر في "من نحن" بس لما يبقى ليها إثبات.'),
            Field::image('photo', 'الصورة', 'people'),
            Field::image('logo', 'لوجو الشركة', 'logos'),
            Field::text('before', 'كان شغال إيه قبل كده'),
            Field::text('months', 'اتوظف بعد كام شهر')->ltr(),
            Field::text('date', 'التاريخ')->ltr(),
            Field::text('cohort', 'الدفعة')->ltr(),
            Field::boolean('is_featured', 'قصة مميزة'),
            Field::boolean('is_published', 'منشور')->default(true),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::textarea('why', 'ليه اختار Senior', 2)->section('القصة الكاملة (للقصص المميزة)'),
            Field::textarea('journey', 'الرحلة', 3),
            Field::textarea('project', 'المشروع', 2),
            Field::textarea('interview', 'الإنترفيو', 2),
            Field::textarea('quote', 'اقتباس', 2),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الخريج'),
            Column::make('title', 'المسمى')->ltr(),
            Column::make('company', 'الشركة')->ltr(),
            Column::make('is_featured', 'مميزة')->boolean(),
            Column::make('is_published', 'منشور')->boolean(),
        ];
    }
}
