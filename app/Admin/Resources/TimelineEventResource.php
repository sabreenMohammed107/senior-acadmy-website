<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\TimelineEvent;

class TimelineEventResource extends Resource
{
    public static string $model = TimelineEvent::class;

    public static string $slug = 'timeline';

    public static string $label = 'حكايتنا (Timeline)';

    public static string $singular = 'مرحلة';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'clock';

    public static array $search = ['title', 'year_label'];

    public static function fields(): array
    {
        return [
            Field::text('number', 'الرقم')->ltr()->placeholder('01'),
            Field::text('year_label', 'السنة')->required()->ltr()->help('لو المرحلة أكتر من سنة اكتبها: 2014|لحد 2016'),
            Field::text('title', 'العنوان')->required()->wide(),
            Field::html('body', 'النص', 6)->required()->help('فقرات <p>، ومسموح بـ <strong> و <a>.'),
            Field::textarea('note', 'ملاحظة جانبية', 2),
            Field::lines('tags', 'أيقونات التخصص', 3)->ltr(),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('number', '#')->ltr(),
            Column::make('year_label', 'السنة')->ltr(),
            Column::make('title', 'العنوان'),
        ];
    }
}
