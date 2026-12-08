<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\PastTrainer;

/** "إيدين علّمت في سينيور على مر السنين" on the about page. */
class PastTrainerResource extends Resource
{
    public static string $model = PastTrainer::class;

    public static string $slug = 'past-trainers';

    public static string $label = 'المدربين السابقين';

    public static string $singular = 'مدرب سابق';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'user';

    public static array $search = ['name', 'track'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'الاسم')->required(),
            Field::text('track', 'الكورس اللي درّبه')->ltr()->placeholder('Java Web'),
            Field::image('image', 'الصورة', 'past-trainers'),
            Field::url('linkedin', 'لينك LinkedIn')->placeholder('https://www.linkedin.com/in/…'),
            Field::boolean('is_active', 'ظاهر')->default(true),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('image', 'الصورة')->image(),
            Column::make('name', 'الاسم'),
            Column::make('track', 'الكورس')->ltr(),
            Column::make('is_active', 'ظاهر')->boolean(),
        ];
    }
}
