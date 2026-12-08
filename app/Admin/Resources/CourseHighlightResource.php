<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseHighlight;

class CourseHighlightResource extends Resource
{
    public static string $model = CourseHighlight::class;

    public static string $slug = 'course-highlights';

    public static string $label = 'بلوكات صفحة الكورس';

    public static string $singular = 'بلوك';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'squares';

    public const SECTIONS = ['mentorship' => 'نظام الـ Mentorship', 'week' => 'شكل أسبوعك', 'after' => 'بعد التخرج', 'laptop' => 'اللابتوب والبيئة'];

    public static array $search = ['title'];

    public static ?string $parent = 'course_id';

    public static bool $copyable = true;

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::select('section', 'القسم', CourseHighlightResource::SECTIONS)->required(),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::text('title', 'العنوان')->required(),
            Field::textarea('body', 'النص', 2),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('section', 'القسم')->badge(CourseHighlightResource::SECTIONS),
            Column::make('title', 'العنوان'),
            Column::make('body', 'النص')->limit(60),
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
            'section' => ['label' => 'القسم', 'options' => self::SECTIONS],
        ];
    }
}
