<?php

use App\Models\Client;
use App\Models\GalleryItem;
use App\Models\Setting;
use App\Models\Video;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* The partner's name is written "EFE-Egypt" (user, 2026-12-15): the gallery, the videos, the clients and the settings said "EFE Egypt". */
return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            [GalleryItem::class, ['title', 'subtitle']],
            [Video::class, ['title']],
            [Client::class, ['name']],
            [Setting::class, ['value', 'label']],
        ];

        foreach ($columns as [$model, $cols]) {
            foreach ($cols as $column) {
                foreach ($model::where($column, 'like', '%EFE Egypt%')->get() as $row) {
                    $row->update([$column => str_replace('EFE Egypt', 'EFE-Egypt', $row->{$column})]);
                }
            }
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // the name stays as the partner writes it
    }
};
