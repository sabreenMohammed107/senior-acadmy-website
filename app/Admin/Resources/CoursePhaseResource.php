<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CoursePhase;

class CoursePhaseResource extends Resource
{
    public static string $model = CoursePhase::class;

    public static string $slug = 'course-phases';

    public static string $label = 'Phases الكورسات';

    public static string $singular = 'Phase';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'flag';

    public static array $search = ['title'];

    public static ?string $parent = 'course_id';

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::text('title', 'العنوان')->required()->wide(),
            Field::text('subtitle', 'العنوان الفرعي')->wide(),
            Field::text('goal', 'الهدف')->wide(),
            Field::number('from_index', 'بتبدأ من محتوى رقم')->default(0)->help('ترتيب أول عنصر في المحتوى بيبدأ من 0.'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'العنوان'),
            Column::make('from_index', 'من'),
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
