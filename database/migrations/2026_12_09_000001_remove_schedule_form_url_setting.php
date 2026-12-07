<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * "سجل بياناتك" in the schedule section used to open a Google Form; it is now a form on the site
 * (type "waitlist" in the admin inbox), so the link setting goes away.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->where('group', 'schedule')->where('key', 'form_url')->delete();
    }

    public function down(): void
    {
        DB::table('settings')->insertOrIgnore([
            'group' => 'schedule', 'key' => 'form_url', 'value' => 'https://forms.gle/kjwMm7uiCo3PnLcY6',
            'type' => 'url', 'label' => 'فورم "سجل بياناتك"', 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
};
