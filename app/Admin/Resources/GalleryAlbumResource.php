<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\GalleryAlbum;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbumResource extends Resource
{
    public const COLLECTIONS = ['home' => 'جاليري الرئيسية', 'proof' => 'من جوه سينيور (الآراء)', 'about' => 'صفحة من نحن'];

    public static string $model = GalleryAlbum::class;

    public static string $slug = 'gallery-albums';

    public static string $label = 'ألبومات الصور';

    public static string $singular = 'ألبوم';

    public static string $group = 'آراء ونجاحات';

    public static string $icon = 'folder';

    public static array $search = ['name', 'key'];

    public static array $order = [['collection', 'asc'], ['sort_order', 'asc'], ['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::select('collection', 'المجموعة', self::COLLECTIONS)->required(),
            Field::text('name', 'اسم الألبوم')->required(),
            Field::text('key', 'الكود')->required()->ltr()->rules('alpha_dash'),
            Field::number('sort_order', 'الترتيب')->default(0),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الألبوم'),
            Column::make('collection', 'المجموعة')->badge(self::COLLECTIONS),
            Column::make('key', 'الكود')->ltr(),
            Column::make('items', 'الصور')->count(),
        ];
    }

    public static function with(): array
    {
        return ['items'];
    }

    public static function filters(): array
    {
        return ['collection' => ['label' => 'المجموعة', 'options' => self::COLLECTIONS]];
    }

    public static function related(Model $record): array
    {
        return [['label' => 'صور الألبوم', 'resource' => 'gallery-items', 'key' => 'gallery_album_id', 'count' => $record->items()->count()]];
    }
}
