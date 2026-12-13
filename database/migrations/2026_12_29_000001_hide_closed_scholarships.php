<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* A closed scholarship is no longer on the page at all; the labels of its switches said it takes interest. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['open_flutter' => 'Full Stack Flutter', 'open_devops' => 'DevOps', 'open_sysadmin' => 'System Administration & Cloud'] as $key => $name) {
            Setting::where('group', 'scholarships')->where('key', $key)
                ->update(['label' => "التقديم مفتوح: {$name} (لو مقفول: المنحة مش بتظهر في الصفحة)"]);
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // only labels changed
    }
};
