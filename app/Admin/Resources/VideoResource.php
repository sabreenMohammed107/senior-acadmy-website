<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\Video;

class VideoResource extends Resource
{
    public static string $model = Video::class;

    public static string $slug = 'videos';

    public static string $label = 'الفيديوهات';

    public static string $singular = 'فيديو';

    public static string $group = 'آراء ونجاحات';

    public static string $icon = 'video';

    public static array $search = ['title', 'topic', 'student_name'];

    public const SECTIONS = ['home' => 'الرئيسية', 'library' => 'مكتبة الفيديوهات', 'proof' => 'فيديوهات الطلاب (صفحة الآراء)'];

    public static array $order = [['section', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function filters(): array
    {
        return ['section' => ['label' => 'المكان', 'options' => self::SECTIONS]];
    }

    public static function fields(): array
    {
        return [
            Field::select('section', 'المكان', self::SECTIONS)->required(),
            Field::text('title', 'العنوان')->required()->wide(),
            Field::url('url', 'لينك الفيديو')->help('يوتيوب أو فيسبوك (فيديو/ريل) أو mp4. فاضي = مكان الفيديو بس.'),
            Field::text('duration', 'المدة')->ltr()->placeholder('18:42'),
            Field::text('kind', 'النوع')->ltr()->placeholder('Workshop'),
            Field::text('topic', 'الموضوع')->ltr()->placeholder('Kubernetes'),
            Field::select('level', 'المستوى', ['مبتدئ' => 'مبتدئ', 'متوسط' => 'متوسط', 'متقدم' => 'متقدم']),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::image('poster', 'صورة الغلاف', 'videos'),
            Field::text('student_name', 'اسم الطالب (فيديوهات الطلاب)'),
            Field::belongsTo('course_id', 'الكورس', Course::class),
            Field::textarea('description', 'الوصف', 2),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'العنوان'),
            Column::make('section', 'المكان')->badge(self::SECTIONS),
            Column::make('topic', 'الموضوع')->ltr(),
            Column::make('duration', 'المدة')->ltr(),
            Column::make('url', 'اللينك')->ltr()->limit(30),
        ];
    }
}
