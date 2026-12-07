<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/* <title>, meta description, Open Graph tags and hero copy of each page in docs/. */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'key' => 'home', 'name' => 'الرئيسية', 'title' => 'Senior Academy',
            ],
            [
                'key' => 'courses', 'name' => 'الكورسات', 'title' => 'الكورسات — Senior Academy',
                'meta_description' => 'كورسات Senior Academy في DevOps و AWS Cloud و Kubernetes و Red Hat: دبلومة DevOps Engineer، 25 مشروع enterprise، ومسار واضح من Linux لحد أول وظيفة.',
                'og_title' => 'الكورسات — Senior Academy',
                'og_description' => '6 برامج في DevOps و Cloud من أول Linux لحد 25 مشروع enterprise.',
                'og_image' => 'assets/photos/grad-1.jpg',
                'hero_title' => '6 برامج من أول <em>Linux</em> لحد 25 مشروع enterprise',
                'hero_subtitle' => '3 برامج أساسية في DevOps و AWS Cloud، و 3 تخصصات في Kubernetes و Red Hat. وكل كورس بيوديك للي بعده في مسار واضح.',
            ],
            [
                'key' => 'devops-diploma', 'name' => 'دبلومة DevOps (لينك المشاركة)', 'title' => 'دبلومة DevOps Engineer 2026 — Senior Academy',
                'meta_description' => '19 مرحلة في 21 أسبوع من Linux لحد Kubernetes و AWS و CI/CD و DevSecOps، مع 6 مشاريع وإنترفيو نهائي وشهادة بـ Verification ID. 12,000 ج.م على دفعتين، والتسجيلات بخصم 20%.',
                'og_title' => 'دبلومة DevOps Engineer 2026 — Senior Academy',
                'og_description' => '21 أسبوع · 6 مشاريع · إنترفيو 1-on-1 · شهادة بـ Verification ID. احجز مكانك في الدفعة الجاية.',
                'og_image' => 'assets/photos/grad-1.jpg',
            ],
            [
                'key' => 'about', 'name' => 'من نحن', 'title' => 'من نحن — Senior Academy',
                'hero_title' => 'من 2013… <em>seniors</em> بيمسكوا إيد اللي جاي وراهم.',
                'hero_subtitle' => 'بدأنا مجموعة مهندسين، كل واحد فينا senior في شركته، بنعلّم اللي اتعلمناه في الشغل الحقيقي. وبعد 13 سنة… بقينا بنعلّم seniors.',
            ],
            [
                'key' => 'testimonials', 'name' => 'آراء الطلاب', 'title' => 'آراء الطلاب وقصص النجاح — Senior Academy',
                'meta_description' => 'فيدباك طلاب Senior Academy الموثق بلينك للأصل، وخريجين اتوظفوا في شركات زي VOIS و IBM و Huawei بلينك LinkedIn، وصور حقيقية من قاعاتنا ودفعاتنا.',
                'og_title' => 'طلابنا بيحكوا — Senior Academy',
                'og_description' => 'فيدباك موثق، وخريجين اتوظفوا، وصور حقيقية من جوه سينيور.',
                'og_image' => 'assets/photos/grad-2.jpg',
                'og_locale' => 'ar_EG',
                'hero_title' => 'طلابنا بيحكوا',
                'hero_subtitle' => 'فيدباك حقيقي من طلاب مسارات DevOps و Cloud، وخريجين اتوظفوا فعلًا. أي حاجة عليها علامة التوثيق ليها لينك للأصل، تقدر تتأكد منه بنفسك.',
            ],
            [
                'key' => 'blog', 'name' => 'تقنية', 'title' => 'تقنية — Senior Academy',
                'hero_title' => 'مقالات وفيديوهات DevOps و Cloud بالعربي',
                'hero_subtitle' => 'شرح عملي لمشاكل حقيقية بنقابلها في الشغل، من فريق Senior.',
            ],
            [
                'key' => 'jobs', 'name' => 'وظائف في المجال', 'title' => 'وظائف في المجال — Senior Academy',
                'hero_title' => 'وظائف في المجال',
                // :roles is replaced with the list of job roles
                'hero_subtitle' => 'بنجمعلك هنا الوظائف المتاحة في مجال الـ Tech أول بأول: :roles. اقرأ تفاصيل الوظيفة وقدّم عليها من رابط الشركة نفسها.',
            ],
            [
                'key' => 'instructor', 'name' => 'سجّل كمحاضر', 'title' => 'سجّل كمحاضر — Senior Academy',
                'hero_title' => 'علّم اللي بتعمله كل يوم',
                'hero_subtitle' => 'لو شغال في DevOps أو Cloud أو SRE وعندك خبرة عملية، انضم لفريق التدريب في Senior ودرّس أفراد وفرق شركات.',
            ],
            [
                'key' => 'job-seeker', 'name' => 'بدوّر على شغل', 'title' => 'بدوّر على شغل — Senior Academy',
                'hero_title' => 'بتدوّر على شغل في DevOps أو Cloud؟',
                'hero_subtitle' => 'سيب بياناتك والـ CV، وفريق الـ Career في Senior هيراجعه ويرشحك للشركات اللي بتدوّر على مهارتك.',
            ],
            [
                'key' => 'login', 'name' => 'دخول الطلاب', 'title' => 'دخول الطلاب — Senior Academy',
                'hero_title' => 'أهلًا بيك تاني',
                'hero_subtitle' => 'كمّل محاضراتك، افتح الـ labs بتاعتك، وتابع تقدمك في المسار.',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['key' => $page['key']], $page);
        }
    }
}
