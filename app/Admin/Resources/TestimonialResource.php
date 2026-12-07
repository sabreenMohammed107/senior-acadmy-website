<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\Testimonial;

class TestimonialResource extends Resource
{
    public static string $model = Testimonial::class;

    public static string $slug = 'testimonials';

    public static string $label = 'آراء الطلاب';

    public static string $singular = 'رأي';

    public static string $group = 'آراء ونجاحات';

    public static string $icon = 'chat';

    public static array $search = ['name', 'text', 'role'];

    public const TYPES = ['course' => 'رأي في كورس', 'instructor' => 'عن المدرب', 'job' => 'اتوظف', 'general' => 'عام'];

    public static function filters(): array
    {
        return ['course_id' => ['label' => 'الكورس', 'options' => Course::orderBy('sort_order')->pluck('title', 'id')->all()], 'type' => ['label' => 'النوع', 'options' => self::TYPES]];
    }

    public static function fields(): array
    {
        return [
            Field::text('name', 'اسم الطالب')->required(),
            Field::text('role', 'الصفة'),
            Field::belongsTo('course_id', 'الكورس', Course::class),
            Field::select('type', 'النوع', self::TYPES),
            Field::number('stars', 'التقييم (1-5)')->rules(['min:1', 'max:5']),
            Field::text('instructor', 'المدرب'),
            Field::textarea('text', 'الرأي', 5)->required(),
            Field::url('proof_url', 'لينك الأصل')->help('لينك البوست أو الكومنت؛ بيظهر علامة التوثيق.'),
            Field::select('source', 'المصدر', ['facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'google' => 'Google', 'whatsapp' => 'WhatsApp', 'other' => 'تاني']),
            Field::image('screenshot', 'سكرين شوت', 'feedback'),
            Field::image('photo', 'صورة الطالب', 'people'),
            Field::text('date', 'التاريخ')->ltr()->placeholder('2026-11'),
            Field::text('cohort', 'الدفعة')->ltr(),
            Field::lines('tags', 'التصنيفات', 3)->ltr()->help('من: labs, instructor, mentors, projects, career, mock, support, cert, environment, recommend, value'),
            Field::boolean('is_published', 'منشور')->default(true),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الطالب'),
            Column::make('text', 'الرأي')->limit(70),
            Column::make('stars', 'التقييم'),
            Column::make('is_published', 'منشور')->boolean(),
        ];
    }
}
