<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Adds 29 more public reviews (each with its screenshot) to the About page's "about.quotes" list.
 * Only reviews whose screenshot is not in the list yet are appended, so dashboard edits survive.
 * The intro text changes only while it is still the seeded one.
 */
return new class extends Migration
{
    public function up(): void
    {
        $settings = collect((require database_path('seeders/data/about_proof.php'))['settings'])->keyBy(0);

        $quotes = Setting::where('group', 'about')->where('key', 'quotes')->first();
        if ($quotes) {
            $current = $quotes->typedValue() ?: [];
            $have = array_column($current, 'proof');
            $new = array_values(array_filter($settings['quotes'][1], fn ($q) => ! in_array($q['proof'], $have, true)));
            if ($new) {
                $quotes->update(['value' => json_encode(array_merge($current, $new), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
            }
        }

        Setting::where('group', 'about')->where('key', 'proof_text')
            ->where('value', 'كل رأي هنا اتكتب علني على LinkedIn أو في جروب DevOps Egypt على Facebook. دوس على "شوف الأصل" وهتلاقي الـ screenshot زي ما هو.')
            ->get()->each(fn (Setting $s) => $s->update(['value' => $settings['proof_text'][1]]));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
