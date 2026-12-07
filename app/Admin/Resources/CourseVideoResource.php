<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\CourseVideo;

class CourseVideoResource extends Resource
{
    public static string $model = CourseVideo::class;

    public static string $slug = 'course-videos';

    public static string $label = 'فيديوهات الكورسات';

    public static string $singular = 'فيديو';

    public static string $group = 'تفاصيل الكورسات';

    /** Edited from the course's page (a tab there), not from the sidebar. */
    public static bool $inNav = false;

    public static string $icon = 'video';

    public static array $search = ['title'];

    public static ?string $parent = 'course_id';

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->required(),
            Field::text('title', 'العنوان')->required()->wide(),
            Field::textarea('description', 'الوصف', 2),
            Field::url('url', 'لينك الفيديو')->help('يوتيوب أو ملف mp4. فاضي = يظهر "الفيديو قريبًا".'),
            Field::image('image', 'صورة الغلاف', 'course-videos'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('image', 'الغلاف')->image(),
            Column::make('title', 'العنوان'),
            Column::make('url', 'اللينك')->ltr(),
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
