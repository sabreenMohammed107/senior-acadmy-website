<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* Meta's verification code for seniorsteps.net (Business Settings ← Domains, Senior Steps); set only while the admin field is still empty. */
return new class extends Migration
{
    public function up(): void
    {
        Setting::where('group', 'seo')->where('key', 'meta_domain_verification')->where(fn ($q) => $q->whereNull('value')->orWhere('value', ''))
            ->get()->each(fn (Setting $s) => $s->update(['value' => 'hv85luhhap0mevg0dw6vopbdexqv3w']));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
