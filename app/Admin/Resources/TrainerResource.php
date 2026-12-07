<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Trainer;

class TrainerResource extends Resource
{
    public static string $model = Trainer::class;

    public static string $slug = 'trainers';

    public static string $label = 'المدربين';

    public static string $singular = 'مدرب';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'user';

    public static array $search = ['name', 'role'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'الاسم')->required(),
            Field::text('role', 'الوظيفة')->ltr(),
            Field::text('title', 'اللقب')->ltr(),
            Field::text('years', 'سنين الخبرة')->ltr()->placeholder('+14'),
            Field::image('image', 'الصورة', 'trainers'),
            Field::lines('tags', 'التخصصات', 3)->ltr(),
            Field::textarea('quote', 'الاقتباس', 2),
            Field::textarea('bio', 'النبذة', 4),
            Field::boolean('is_lead', 'رئيس فريق التدريب'),
            Field::boolean('is_active', 'ظاهر')->default(true),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('image', 'الصورة')->image(),
            Column::make('name', 'الاسم'),
            Column::make('role', 'الوظيفة')->ltr(),
            Column::make('is_lead', 'رئيس الفريق')->boolean(),
            Column::make('is_active', 'ظاهر')->boolean(),
        ];
    }
}
