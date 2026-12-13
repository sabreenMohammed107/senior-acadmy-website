<?php

use App\Models\Page;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use App\Models\Video;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/*
 * Makes the "طلابنا" page say only what its proofs show, and fills what was missing:
 * - Mohammed Emam's review carried the screenshot of an unrelated poll, the WhatsApp source and 5 stars nobody gave.
 *   It now has the screenshot of his own Facebook comment.
 * - Reviews without themes get them, and two names are written for visitors.
 * - Two graduates' jobs follow their LinkedIn screenshots, and a few Arabic names are spelled right.
 * - The three Facebook videos get a cover, and the page's intro promises screenshots, which is what the reviews have.
 * Each row changes only while it still holds the old value, so edits made in the dashboard survive.
 */
return new class extends Migration
{
    private const OLD_META = 'فيدباك طلاب Senior Academy الموثق بلينك للأصل، وخريجين اتوظفوا في شركات زي VOIS و IBM و Huawei بلينك LinkedIn، وصور حقيقية من قاعاتنا ودفعاتنا.';

    private const META = 'آراء طلاب Senior Academy بالسكرين شوت الأصلي، وخريجين اشتغلوا في شركات زي VOIS و IBM و Huawei، وشهادات دولية وصور حقيقية من قاعاتنا ودفعاتنا.';

    private const OLD_HERO = 'فيدباك حقيقي من طلاب مسارات DevOps و Cloud، وخريجين اتوظفوا فعلًا. أي حاجة عليها علامة التوثيق ليها لينك للأصل، تقدر تتأكد منه بنفسك.';

    private const HERO = 'آراء حقيقية من طلاب مسارات DevOps و Cloud، وخريجين اشتغلوا في شركات كبيرة. دوس على علامة التوثيق وهتشوف السكرين شوت الأصلي بنفسك.';

    public function up(): void
    {
        $this->testimonials();
        $this->stories();

        foreach ([
            '1330332509178552' => 'assets/videos/feedback-set-elkol.jpg',
            '971819905924063' => 'assets/videos/spotlight-amir-elkhateeb.jpg',
            '1355328146582292' => 'assets/videos/spotlight-omar-tokal.jpg',
        ] as $id => $poster) {
            Video::where('section', 'proof')->where('url', 'like', "%/videos/{$id}%")
                ->where(fn ($q) => $q->whereNull('poster')->orWhere('poster', ''))->update(['poster' => $poster]);
        }

        Page::where('key', 'testimonials')->where('meta_description', self::OLD_META)->update(['meta_description' => self::META]);
        Page::where('key', 'testimonials')->where('hero_subtitle', self::OLD_HERO)->update(['hero_subtitle' => self::HERO]);

        app(SiteCache::class)->flush();
    }

    private function testimonials(): void
    {
        Testimonial::where('name', 'Mohammed Emam')
            ->where(fn ($q) => $q->whereNull('screenshot')->orWhere('screenshot', 'like', '%objPQtRg9DyPfvLoHItQF9rRgr0YVFRMjmVL3WpZ%'))
            ->update(['screenshot' => 'assets/proof/fb-mohammed-emam.jpg', 'proof_url' => null, 'source' => 'facebook', 'stars' => null]);

        // written out from what each review says
        $tags = [
            'متدرب من تونس' => ['tags' => ['environment']],
            'Yousef Mohamed' => ['tags' => ['instructor', 'career', 'recommend'], 'instructor' => 'م. جمال محمد'],
            'متدرب في ورشة Senior DevOps' => ['tags' => ['career']],
        ];
        foreach ($tags as $name => $values) {
            Testimonial::where('name', $name)->get()->filter(fn (Testimonial $t) => ! $t->tags)
                ->each(fn (Testimonial $t) => $t->update($values));
        }
        // he also thanks the academy for following up after the course ended
        Testimonial::where('screenshot', 'assets/proof/li-mostafa-ashraf.jpg')->get()
            ->filter(fn (Testimonial $t) => $t->tags === ['instructor'])
            ->each(fn (Testimonial $t) => $t->update(['tags' => ['instructor', 'support']]));

        Testimonial::where('screenshot', 'assets/proof/fb-anon-853.jpg')->where('name', 'Anonymous member')
            ->update(['name' => 'عضو مجهول الاسم']);
        Testimonial::where('screenshot', 'assets/proof/li-sami-hajji.jpg')->where('role', 'من فلسطين')
            ->update(['role' => 'متابع من فلسطين']);
    }

    private function stories(): void
    {
        SuccessStory::where('name', 'Omar Tokal')->whereNull('before')->update(['before' => 'Drop Me · Jr Cloud DevOps Engineer']);
        SuccessStory::where('name', 'Amir Elkhateeb')->where('title', 'Information Technology Engineering')
            ->update(['title' => 'IT Infrastructure Engineer']);

        $names = [
            'عمر حسن على' => 'عمر حسن علي',
            'محمد عبدالستار احمد' => 'محمد عبدالستار أحمد',
            'احمد محمد جلال سليم' => 'أحمد محمد جلال سليم',
            'كريم مجدي احمد' => 'كريم مجدي أحمد',
            'محمد خالد احمد رامي' => 'محمد خالد أحمد رامي',
        ];
        foreach ($names as $from => $to) {
            SuccessStory::where('name', $from)->update(['name' => $to]);
        }
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
