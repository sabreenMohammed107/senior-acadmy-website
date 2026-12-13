<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* The mobile scholarship has a new name; its switch in the admin shows it too. */
return new class extends Migration
{
    public function up(): void
    {
        Setting::where('group', 'scholarships')->where('key', 'open_flutter')
            ->update(['label' => 'التقديم مفتوح: Agentic AI Flutter Full Stack Mobile Apps (لو مقفول: المنحة مش بتظهر في الصفحة)']);

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // only a label changed
    }
};
