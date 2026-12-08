<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Course;
use App\Models\Faq;

class FaqResource extends Resource
{
    public static string $model = Faq::class;

    public static string $slug = 'faqs';

    public static string $label = 'الأسئلة الشائعة';

    public static string $singular = 'سؤال';

    public static string $group = 'الكورسات';

    public static string $icon = 'question';

    public static array $search = ['question', 'answer'];

    public static ?string $parent = 'course_id';

    public static bool $copyable = true;

    public static array $order = [['course_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function with(): array
    {
        return ['course'];
    }

    public static function filters(): array
    {
        return ['course_id' => ['label' => 'الكورس', 'options' => Course::orderBy('sort_order')->pluck('title', 'id')->all()]];
    }

    public static function fields(): array
    {
        return [
            Field::belongsTo('course_id', 'الكورس', Course::class)->help('فاضي = سؤال عام.'),
            Field::text('question', 'السؤال')->required()->wide(),
            Field::textarea('answer', 'الإجابة', 4)->required(),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('question', 'السؤال'),
            Column::make('course.title', 'الكورس'),
            Column::make('is_active', 'ظاهر')->boolean(),
            Column::make('sort_order', 'الترتيب'),
        ];
    }
}
