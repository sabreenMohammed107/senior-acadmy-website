<?php

namespace Database\Seeders;

use App\Models\FeatureItem;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

/*
 * Icon + title + text lists. From data.js: why13, why, verify, instructor_creds.
 * From the page scripts: home_next (index.html), instructor_perks and instructor_steps
 * (instructor.html), seeker_steps and seeker_perks (job-seeker.html).
 */
class FeatureItemSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $rows = $this->data('features');

        $pages = [
            'home_next' => [
                ['rocket', 'احجز في دفعة', 'ابدأ أول مسار ليك في DevOps أو Cloud.', '/courses', 'شوف الكورسات'],
                ['users', 'سجّل كمحاضر', 'عندك خبرة في المجال؟ انضم لفريق التدريب.', '/instructor', 'قدّم دلوقتي'],
                ['briefcase', 'بدوّر على شغل', 'سيب الـ CV بتاعك ونرشحك للشركات.', '/job-seeker', 'ارفع الـ CV'],
            ],
            'instructor_perks' => [
                ['card', 'عائد مجزي', 'بالساعة أو بالمسار.'],
                ['clock', 'مواعيد مرنة', 'مسائي أو ويك إند.'],
                ['flask', 'Labs جاهزة', 'بنية وأدوات ومنهج.'],
                ['users', 'مجتمع مهندسين', 'شبكة علاقات قوية في السوق.'],
            ],
            'instructor_steps' => [
                ['upload', 'قدّم الطلب', 'البيانات والـ CV ومجالات التدريس.'],
                ['users', 'مقابلة تقنية', 'كلام عن خبرتك والمشاريع اللي اشتغلت عليها.'],
                ['play', 'Demo session', 'تشرح موضوع 20 دقيقة قدام فريقنا.'],
                ['rocket', 'أول دفعة', 'بنجهزك بالمنهج والـ labs وتبدأ.'],
            ],
            'seeker_steps' => [
                ['upload', 'ارفع الـ CV', 'في دقيقتين من غير حساب.'],
                ['search', 'مراجعة من فريق الـ Career', 'ملاحظات على الـ CV والـ LinkedIn لو محتاج.'],
                ['users', 'Mock interview', 'جلسة تجريبية لو داخل على أول وظيفة.'],
                ['briefcase', 'ترشيح للشركات', 'بنبعت ملفك للوظايف اللي تناسبك.'],
            ],
            'seeker_perks' => [
                ['award', 'مجاني', 'الخدمة مجانية للخريجين.'],
                ['shield', 'خصوصية', 'الـ CV بيتبعت بموافقتك بس.'],
            ],
        ];

        foreach ($pages as $group => $items) {
            foreach ($items as $i => $item) {
                $rows[] = [
                    'group' => $group, 'icon' => $item[0], 'title' => $item[1], 'body' => $item[2],
                    'link' => $item[3] ?? null, 'link_label' => $item[4] ?? null, 'sort_order' => $i + 1,
                ];
            }
        }

        foreach ($rows as $row) {
            FeatureItem::updateOrCreate(['group' => $row['group'], 'sort_order' => $row['sort_order']], $row);
        }
    }
}
