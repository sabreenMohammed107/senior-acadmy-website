<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Partner;

class PartnerResource extends Resource
{
    public static string $model = Partner::class;

    public static string $slug = 'partners';

    public static string $label = 'الشركاء';

    public static string $singular = 'شريك';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'handshake';

    public static array $search = ['name', 'full_name'];

    public static function fields(): array
    {
        return [
            Field::text('name', 'الاسم المختصر')->required(),
            Field::text('full_name', 'الاسم الكامل'),
            Field::text('badge', 'الشارة'),
            Field::number('since_year', 'شريك من سنة'),
            Field::image('logo', 'اللوجو', 'partners'),
            Field::repeater('highlights', 'الأرقام', [Field::text('value', 'الرقم')->ltr(), Field::text('label', 'الوصف')]),
            Field::text('cta_title', 'عنوان الدعوة')->wide(),
            Field::textarea('cta_text', 'نص الدعوة', 2),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الشريك'),
            Column::make('full_name', 'الاسم الكامل'),
            Column::make('is_active', 'ظاهر')->boolean(),
        ];
    }
}
