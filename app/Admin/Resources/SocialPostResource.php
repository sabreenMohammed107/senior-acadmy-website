<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\SocialPost;

class SocialPostResource extends Resource
{
    public static string $model = SocialPost::class;

    public static string $slug = 'social-posts';

    public static string $label = 'بوستات السوشيال';

    public static string $singular = 'بوست';

    public static string $group = 'آراء ونجاحات';

    public static string $icon = 'link';

    public static array $search = ['title', 'url'];

    public static function fields(): array
    {
        return [
            Field::select('platform', 'المنصة', ['facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram'])->required()->default('facebook'),
            Field::url('url', 'اللينك')->required()->wide(),
            Field::text('title', 'العنوان')->required(),
            Field::text('subtitle', 'الوصف'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('title', 'العنوان'),
            Column::make('platform', 'المنصة')->ltr(),
            Column::make('url', 'اللينك')->ltr()->limit(40),
        ];
    }
}
