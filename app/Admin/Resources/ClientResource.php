<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Client;

class ClientResource extends Resource
{
    public static string $model = Client::class;

    public static string $slug = 'clients';

    public static string $label = 'الشركات (العملاء)';

    public static string $singular = 'شركة';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'building';

    public static array $search = ['name'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'اسم الشركة')->required(),
            Field::image('logo', 'اللوجو', 'clients'),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('logo', 'اللوجو')->image(),
            Column::make('name', 'الشركة'),
            Column::make('is_active', 'ظاهر')->boolean(),
            Column::make('sort_order', 'الترتيب'),
        ];
    }
}
