<?php

use App\Models\Setting;
use App\Models\SocialPost;
use App\Models\Testimonial;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Feedback links that pointed to single posts on our Facebook page now open the page's Reviews tab,
 * where every review is in one place. The bare page link stays as it is.
 * The footer no longer says the content comes from the 2026 brochures; the line goes only while it holds that text.
 */
return new class extends Migration
{
    private const REVIEWS = 'https://www.facebook.com/seniorsteps.it/reviews';

    public function up(): void
    {
        $onOurPage = fn ($q, string $col) => $q->where($col, 'like', '%facebook.com/seniorsteps.it/%')
            ->where($col, 'not like', '%facebook.com/seniorsteps.it/reviews%');

        $onOurPage(SocialPost::query(), 'url')->get()
            ->each(fn (SocialPost $p) => $p->update(['url' => self::REVIEWS]));
        $onOurPage(Testimonial::query(), 'proof_url')->get()
            ->each(fn (Testimonial $t) => $t->update(['proof_url' => self::REVIEWS]));

        Setting::where('group', 'general')->where('key', 'copyright_note')
            ->where('value', 'محتوى المسارات وقصص النجاح من الكتيبات الرسمية لدبلومات 2026')
            ->get()->each(fn (Setting $s) => $s->update(['value' => '']));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
