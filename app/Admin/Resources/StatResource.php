<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Stat;

class StatResource extends Resource
{
    public const GROUPS = [
        'home_hero' => 'الرئيسية: حقائق الهيرو',
        'home_band' => 'الرئيسية: الباند الأحمر (صف 1)',
        'home_band_2' => 'الرئيسية: الباند الأحمر (صف 2)',
        'about_hero' => 'من نحن: الهيرو',
        'about_timeline' => 'من نحن: أرقام الحكاية',
        'about_numbers' => 'من نحن: إحصائيات بنعتز بها',
        'about_returning' => 'من نحن: بييجوا وبيرجعوا',
        'employment_chart' => 'من نحن: جراف الشغالين',
    ];

    public static string $model = Stat::class;

    public static string $slug = 'stats';

    public static string $label = 'الأرقام والإحصائيات';

    public static string $singular = 'رقم';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'chart';

    public static array $search = ['value', 'label'];

    public static array $order = [['group', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::select('group', 'المكان', self::GROUPS)->required(),
            Field::text('value', 'الرقم')->required()->ltr()->placeholder('+2,500'),
            Field::text('label', 'الوصف')->required()->help('في الجراف: السنة.'),
            Field::text('note', 'تمييز')->ltr()->help('hot أو big أو hi لتمييز الرقم في التصميم.'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('value', 'الرقم')->ltr(),
            Column::make('label', 'الوصف'),
            Column::make('group', 'المكان')->badge(self::GROUPS),
            Column::make('sort_order', 'الترتيب'),
        ];
    }

    public static function filters(): array
    {
        return ['group' => ['label' => 'المكان', 'options' => self::GROUPS]];
    }
}
