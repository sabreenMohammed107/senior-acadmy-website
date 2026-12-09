<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* The site's GA4 property ("Senior Academy" → seniorsteps.net); set only while the admin field is still empty. */
return new class extends Migration
{
    public function up(): void
    {
        Setting::where('group', 'seo')->where('key', 'ga4_id')->where(fn ($q) => $q->whereNull('value')->orWhere('value', ''))
            ->get()->each(fn (Setting $s) => $s->update(['value' => 'G-1NNBZGZ4XY']));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
