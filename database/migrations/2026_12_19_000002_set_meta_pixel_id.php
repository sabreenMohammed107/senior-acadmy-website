<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* The site's Meta Pixel ("seniorsteps.net Website" in the Senior Steps business); set only while the admin field is still empty. */
return new class extends Migration
{
    public function up(): void
    {
        Setting::where('group', 'seo')->where('key', 'meta_pixel_id')->where(fn ($q) => $q->whereNull('value')->orWhere('value', ''))
            ->get()->each(fn (Setting $s) => $s->update(['value' => '1842464526800388']));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
