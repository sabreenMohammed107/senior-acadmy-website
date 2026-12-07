<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\FeatureItem;

class FeatureItemResource extends Resource
{
    public const GROUPS = [
        'why13' => 'الرئيسية: 13 سبب',
        'verify' => 'الشهادة الموثقة: ملف المتدرب',
        'instructor_creds' => 'شهادات م. جمال',
        'home_next' => 'الرئيسية: خطوتك الجاية',
        'instructor_perks' => 'سجّل كمحاضر: ليه تدرّس معانا',
        'instructor_steps' => 'سجّل كمحاضر: خطوات الانضمام',
        'seeker_steps' => 'بدوّر على شغل: إزاي بنساعدك',
        'seeker_perks' => 'بدوّر على شغل: المميزات',
        'why' => 'أسباب قديمة (مش ظاهرة)',
    ];

    public static string $model = FeatureItem::class;

    public static string $slug = 'feature-items';

    public static string $label = 'القوائم والمميزات';

    public static string $singular = 'عنصر';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'list';

    public static array $search = ['title', 'body'];

    public static array $order = [['group', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::select('group', 'القائمة', self::GROUPS)->required(),
            Field::text('icon', 'الأيقونة')->ltr()->suggestions(Registry::siteIcons()),
            Field::text('title', 'العنوان')->required()->wide(),
            Field::textarea('body', 'النص', 3),
            Field::text('link', 'اللينك')->ltr(),
            Field::text('link_label', 'نص اللينك'),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'العنوان'),
            Column::make('group', 'القائمة')->badge(self::GROUPS),
            Column::make('icon', 'الأيقونة')->ltr(),
            Column::make('is_active', 'ظاهر')->boolean(),
            Column::make('sort_order', 'الترتيب'),
        ];
    }

    public static function filters(): array
    {
        return ['group' => ['label' => 'القائمة', 'options' => self::GROUPS]];
    }
}
