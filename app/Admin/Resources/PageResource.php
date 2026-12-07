<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Page;

class PageResource extends Resource
{
    public static string $model = Page::class;

    public static string $slug = 'pages';

    public static string $label = 'الصفحات و SEO';

    public static string $singular = 'صفحة';

    public static string $group = 'الصفحات والمحتوى';

    public static string $icon = 'document';

    public static array $search = ['name', 'title'];

    public static array $order = [['id', 'asc']];

    public static bool $creatable = false;

    public static bool $deletable = false;

    public static function fields(): array
    {
        return [
            Field::text('name', 'اسم الصفحة')->required()->section('الصفحة'),
            Field::text('key', 'الكود')->required()->ltr()->unique('pages')->help('بيستخدمه الكود، متغيروش.'),
            Field::html('hero_title', 'عنوان الهيرو', 2)->help('مسموح بـ <em> للكلمة المميزة.'),
            Field::textarea('hero_subtitle', 'وصف الهيرو', 3),
            Field::text('title', 'عنوان التاب (title)')->required()->wide()->section('SEO'),
            Field::textarea('meta_description', 'Meta description', 3)->help('أحسن حاجة من 120 لـ 160 حرف.'),
            Field::text('og_title', 'عنوان المشاركة (og:title)')->wide(),
            Field::textarea('og_description', 'وصف المشاركة (og:description)', 2),
            Field::image('og_image', 'صورة المشاركة (og:image)', 'seo'),
            Field::text('og_locale', 'og:locale')->ltr()->placeholder('ar_EG'),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الصفحة'),
            Column::make('title', 'العنوان'),
            Column::make('meta_description', 'الوصف')->limit(60),
        ];
    }
}
