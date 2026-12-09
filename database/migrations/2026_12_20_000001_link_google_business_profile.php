<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Ties the site to the academy's Google Business Profile and its real social pages:
 * the LinkedIn company page (footer icon), the map link opens the profile itself,
 * and the extra sameAs pages (second Facebook page, the profile) go in the home page's schema.
 * Each value is set only while the admin field still holds its empty or seeded default.
 */
return new class extends Migration
{
    public function up(): void
    {
        Setting::firstOrCreate(['group' => 'seo', 'key' => 'same_as'], [
            'value' => "https://www.facebook.com/seniorsteps.tech\nhttps://g.page/r/Cdb4hPKXaahIEBM",
            'type' => 'textarea',
            'label' => 'روابط تانية بتاعتنا لجوجل (sameAs): بروفايل Google Business وصفحات زيادة، لينك في كل سطر',
            'sort_order' => 4,
        ]);

        Setting::where('group', 'social')->where('key', 'linkedin')->where(fn ($q) => $q->whereNull('value')->orWhere('value', ''))
            ->get()->each(fn (Setting $s) => $s->update(['value' => 'https://www.linkedin.com/company/senior-academy']));

        Setting::where('group', 'contact')->where('key', 'map_url')->where(fn ($q) => $q->whereNull('value')->orWhere('value', '')->orWhere('value', 'like', 'https://www.google.com/maps/search/%'))
            ->get()->each(fn (Setting $s) => $s->update(['value' => 'https://maps.google.com/?cid=5235550668147980502']));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Setting::where('group', 'seo')->where('key', 'same_as')->delete();
    }
};
