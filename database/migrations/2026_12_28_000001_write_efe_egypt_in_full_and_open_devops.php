<?php

use App\Models\GalleryItem;
use App\Models\Setting;
use App\Models\Video;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * The partner's name is always "EFE Egypt": the gallery and the videos said "EFE" alone.
 * The DevOps scholarship takes applications now, next to Flutter.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach ([[GalleryItem::class, ['title', 'subtitle']], [Video::class, ['title']]] as [$model, $columns]) {
            foreach ($columns as $column) {
                foreach ($model::where($column, 'like', '%EFE%')->get() as $row) {
                    $row->update([$column => preg_replace('/(?<![A-Za-z])EFE(?! Egypt)(?![A-Za-z])/', 'EFE Egypt', $row->{$column})]);
                }
            }
        }

        Setting::where('group', 'scholarships')->where('key', 'open_devops')->update(['value' => '1']);

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // the names stay; the DevOps switch is in the admin settings
    }
};
