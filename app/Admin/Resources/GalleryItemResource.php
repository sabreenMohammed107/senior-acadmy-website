<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;

class GalleryItemResource extends Resource
{
    public static string $model = GalleryItem::class;

    public static string $slug = 'gallery-items';

    public static string $label = 'الصور';

    public static string $singular = 'صورة';

    public static string $group = 'آراء ونجاحات';

    public static string $icon = 'photo';

    public static array $search = ['title', 'subtitle'];

    public static ?string $parent = 'gallery_album_id';

    public static array $order = [['gallery_album_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::belongsTo('gallery_album_id', 'الألبوم', GalleryAlbum::class, 'admin_label')->required(),
            Field::text('title', 'العنوان')->required(),
            Field::text('subtitle', 'السطر التاني'),
            Field::image('image', 'الصورة', 'gallery')->help('فاضي = كارت بأيقونة بس (مشاريع التخرج والمنح).'),
            Field::text('icon', 'الأيقونة (للكروت من غير صورة)')->ltr()->suggestions(Registry::siteIcons()),
            Field::image('thumb', 'صورة مصغرة WebP (اختياري)', 'gallery'),
            Field::image('full', 'صورة كبيرة WebP (اختياري)', 'gallery'),
            Field::number('width', 'العرض'),
            Field::number('height', 'الارتفاع'),
            Field::text('date', 'التاريخ')->ltr(),
            Field::text('cohort', 'الدفعة')->ltr(),
            Field::number('sort_order', 'الترتيب')->default(0),
            Field::boolean('is_active', 'ظاهر')->default(true),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('image', 'الصورة')->image(),
            Column::make('title', 'العنوان'),
            Column::make('album.admin_label', 'الألبوم'),
            Column::make('is_active', 'ظاهر')->boolean(),
            Column::make('sort_order', 'الترتيب'),
        ];
    }

    public static function with(): array
    {
        return ['album'];
    }

    public static function filters(): array
    {
        return ['gallery_album_id' => ['label' => 'الألبوم', 'options' => GalleryAlbum::orderBy('collection')->orderBy('sort_order')->get()->pluck('admin_label', 'id')->all()]];
    }
}
