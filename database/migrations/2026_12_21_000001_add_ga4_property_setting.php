<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* The GA4 property the admin's "إحصائيات الموقع" page reads (property "seniorsteps.net", account "Senior Academy"). */
return new class extends Migration
{
    public function up(): void
    {
        Setting::firstOrCreate(['group' => 'seo', 'key' => 'ga4_property_id'], [
            'value' => '568549922', 'type' => 'text', 'label' => 'Google Analytics 4: رقم الـ Property (للإحصائيات في لوحة التحكم)', 'sort_order' => 1,
        ]);

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Setting::where('group', 'seo')->where('key', 'ga4_property_id')->delete();
    }
};
