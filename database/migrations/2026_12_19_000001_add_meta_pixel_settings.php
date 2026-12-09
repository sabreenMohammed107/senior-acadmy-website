<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * The Meta Pixel ID and the domain verification code, edited under الإعدادات ← التتبع (Analytics).
 * Empty = no pixel and no verification tag. The Conversions API token stays in the server's .env (META_CAPI_TOKEN).
 */
return new class extends Migration
{
    public function up(): void
    {
        Setting::firstOrCreate(['group' => 'seo', 'key' => 'meta_pixel_id'], [
            'value' => '', 'type' => 'text', 'label' => 'Meta Pixel: رقم الـ Pixel (Dataset ID)', 'sort_order' => 2,
        ]);
        Setting::firstOrCreate(['group' => 'seo', 'key' => 'meta_domain_verification'], [
            'value' => '', 'type' => 'text', 'label' => 'Meta: كود توثيق الدومين (content بتاع facebook-domain-verification)', 'sort_order' => 3,
        ]);

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Setting::where('group', 'seo')->whereIn('key', ['meta_pixel_id', 'meta_domain_verification'])->delete();
    }
};
