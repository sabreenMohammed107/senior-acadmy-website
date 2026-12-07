<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseProject;

class CourseProjectResource extends Resource
{
    public static string $model = CourseProject::class;

    public static string $slug = 'course-projects';

    public static string $label = 'مشاريع الكورسات';

    public static string $singular = 'مشروع';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'rocket';

    public static array $search = ['title'];

    public static ?string $parent = 'course_id';

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::text('title', 'المشروع')->required()->wide()->ltr(),
            Field::text('type', 'النوع')->ltr(),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::textarea('description', 'الوصف', 3),
            Field::lines('tools', 'الأدوات', 3)->ltr(),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'المشروع')->ltr(),
            Column::make('type', 'النوع')->ltr(),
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
