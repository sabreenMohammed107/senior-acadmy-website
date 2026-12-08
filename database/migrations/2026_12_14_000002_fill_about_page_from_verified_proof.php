<?php

use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Fills "من نحن" with what the proof folders back up (see docs/about-page-proof-analysis.md):
 * the honor roll of 24 DevOps diploma graduates, public feedback with its screenshot, polls,
 * certificates trainees earned, and new gallery photos. The alumni companies list now holds only
 * employers with proof. A setting the dashboard already changed is left alone: existing values are
 * replaced only while they still read as seeded.
 */
return new class extends Migration
{
    public function up(): void
    {
        $data = require database_path('seeders/data/about_proof.php');

        // New settings: created if missing, never overwritten.
        foreach ($data['settings'] as $i => [$key, $value, $type, $label]) {
            Setting::firstOrCreate(
                ['group' => 'about', 'key' => $key],
                [
                    'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $value,
                    'type' => $type,
                    'label' => $label,
                    'sort_order' => 40 + $i,
                ],
            );
        }

        // Existing settings: replaced only while they still hold the seeded wording.
        foreach ($data['replace'] as $key => [$olds, $new]) {
            $setting = Setting::where('group', 'about')->where('key', $key)->first();
            if ($setting && in_array($setting->typedValue(), $olds, true)) {
                $setting->value = is_array($new) ? json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $new;
                $setting->save();
            }
        }

        // Gallery: the new photos join the "about" album after what is there.
        $album = GalleryAlbum::where('collection', 'about')->orderBy('sort_order')->first();
        if ($album) {
            $next = (int) GalleryItem::where('gallery_album_id', $album->id)->max('sort_order');
            foreach ($data['gallery'] as [$image, $title]) {
                GalleryItem::firstOrCreate(
                    ['gallery_album_id' => $album->id, 'image' => $image],
                    ['title' => $title, 'sort_order' => ++$next, 'is_active' => true],
                );
            }
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
