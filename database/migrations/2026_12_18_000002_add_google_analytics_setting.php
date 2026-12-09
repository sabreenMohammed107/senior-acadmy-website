<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* The GA4 Measurement ID, edited under الإعدادات ← التتبع (Analytics). Empty = no tracking script. */
return new class extends Migration
{
    public function up(): void
    {
        Setting::firstOrCreate(['group' => 'seo', 'key' => 'ga4_id'], [
            'value' => '', 'type' => 'text', 'label' => 'Google Analytics 4: الـ Measurement ID (G-XXXXXXX)', 'sort_order' => 1,
        ]);

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Setting::where('group', 'seo')->where('key', 'ga4_id')->delete();
    }
};
