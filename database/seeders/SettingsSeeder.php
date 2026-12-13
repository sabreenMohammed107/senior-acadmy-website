<?php

namespace Database\Seeders;

use App\Models\Setting;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

/*
 * Single-instance content from docs/: assets/data.js (contact, schedule),
 * assets/app.js (header, footer, social, newsletter), index.html (hero, schedule copy),
 * about.html (intro, vision, mission, lists) and testimonials.html (labels).
 */
class SettingsSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $c = $this->data('contact');
        $schedule = $this->data('schedule');
        $labels = $this->data('testimonial_labels');
        $proof = $this->data('about_proof');

        $settings = [
            'general' => [
                ['site_name', 'Senior Academy', 'text', 'اسم الموقع'],
                ['tagline', 'Your DevOps and Cloud Senior Partner', 'text', 'الشعار (Slogan)'],
                ['logo_white', 'assets/senior-logo-white.png', 'image', 'اللوجو الأبيض (الوضع الغامق)'],
                ['logo_dark', 'assets/senior-logo-transparent.png', 'image', 'اللوجو الملون (الوضع الفاتح)'],
                ['mark', 'assets/senior-mark.png', 'image', 'علامة Senior'],
                ['copyright', '© 2026 Senior Academy — Services & Solutions · Your DevOps and Cloud Senior Partner', 'text', 'سطر الحقوق'],
                ['copyright_note', '', 'text', 'ملاحظة الحقوق'],
                ['promo_video', $c['promo_video'], 'url', 'فيديو الكورسات (يوتيوب أو mp4، فاضي = عرض الصور)'],
                ['categories_all_label', $c['categories_all_label'], 'text', 'عنوان فلتر كل المسارات'],
                ['login_label', 'دخول الطلاب', 'text', 'زرار دخول الطلاب'],
            ],

            'navigation' => [
                ['main', [
                    ['url' => '/', 'label' => 'الرئيسية', 'key' => 'home'],
                    ['url' => '/courses', 'label' => 'الكورسات', 'key' => 'courses'],
                    ['url' => '/about', 'label' => 'من نحن', 'key' => 'about'],
                    ['url' => '/testimonials', 'label' => 'آراء الطلاب', 'key' => 'testimonials'],
                    ['url' => '/blog', 'label' => 'تقنية', 'key' => 'blog'],
                    ['url' => '/jobs', 'label' => 'وظائف في المجال', 'key' => 'jobs'],
                ], 'json', 'القائمة الرئيسية'],
                ['more', [
                    ['url' => '/instructor', 'label' => 'سجّل كمحاضر', 'key' => 'instructor'],
                    ['url' => '/job-seeker', 'label' => 'بدوّر على شغل', 'key' => 'seeker'],
                ], 'json', 'روابط إضافية في القائمة'],
            ],

            'hero' => [
                ['title_prefix', 'اتعلم', 'text', 'العنوان: أول كلمة'],
                ['title_highlight', 'DevOps & Cloud', 'text', 'العنوان: الجزء الإنجليزي'],
                ['title_line2', 'زي ما بيتشغّل في الشركات', 'text', 'العنوان: السطر التاني'],
                ['lead', 'أكاديمية متخصصة في DevOps و Cloud بس. Labs على بنية حقيقية، مدربين شغالين في المجال، ومشروع تخرج تعرضه في أي إنترفيو.', 'textarea', 'سطر التعريف'],
                ['cta_primary_label', 'مواعيد الدفعات الجاية', 'text', 'الزرار الأحمر'],
                ['cta_primary_url', '#schedule', 'url', 'لينك الزرار الأحمر'],
                ['cta_secondary_label', 'دبلومة DevOps الكاملة', 'text', 'الزرار التاني'],
                ['cta_secondary_url', '/courses/devops-diploma', 'url', 'لينك الزرار التاني'],
                ['stories_title', 'غيّروا مسارهم معانا', 'text', 'عنوان شريط قصص النجاح'],
                ['clients_title', 'شركات دربنا فرقها', 'text', 'عنوان شريط الشركات'],
            ],

            // section headings and program blocks on the home page
            'home' => [
                ['programs_chip', 'برامج Senior 2026', 'text', 'شارة قسم البرامج'],
                ['programs_title', '3 برامج، كل واحد بيوصلك لمكان', 'text', 'عنوان قسم البرامج'],
                ['programs_intro', 'البرنامج الأساسي دبلومة DevOps، وبرنامج الكلاود للي عايز يتخصص AWS، وبرنامج المشاريع للي عايز 25 مشروع enterprise على إيده.', 'textarea', 'وصف قسم البرامج'],
                ['programs', [
                    [
                        'course' => 'devops-diploma',
                        'tag' => '01 البرنامج الأساسي',
                        'promise' => '19 مرحلة من الصفر <b>لأول وظيفة DevOps</b>',
                        'lead' => 'الدورة الكاملة للـ DevOps لفة بلفة: من Linux و Scripting لحد Kubernetes و Cloud و CI/CD و DevSecOps، بمحاضرات + Hands-on و Mentor Labs مباشرة و 6 مشاريع فاينال، وإنترفيو 1-on-1 مسجل، وشهادة بـ Verification ID.',
                        'cta' => 'تفاصيل الدبلومة كاملة',
                    ],
                    [
                        'course' => 'aws-pro',
                        'tag' => '02 برنامج الكلاود',
                        'promise' => 'التجهيز الكامل لامتحان <b dir="ltr">AWS Solutions Architect – Professional</b>',
                        'lead' => 'تجهيز كامل وشامل لـ 3 امتحانات دولية من AWS، بتدريب عملي على Cases مختلفة على منصة AWS حقيقية، مش simulator.',
                        'cta' => 'تفاصيل برنامج الكلاود',
                        'certs_title' => 'تجهيز لـ 3 امتحانات دولية، سلم واحد من <bdi dir="ltr">Foundational</bdi> لـ <bdi dir="ltr">Professional</bdi>',
                        'certs_kicker' => 'كل محاضرة بتغطي domain من domains الامتحان',
                    ],
                    [
                        'course' => 'devops-workshop',
                        'tag' => '03 برنامج المشاريع <b>(برنامج المحترفين)</b>',
                        'promise' => 'أكتر دبلومة متقدمة في Senior. <b>للمحترفين بس.</b>',
                        'lead' => 'مفيش أساسيات ومفيش سلايدز: تطبيق مباشر و Troubleshooting على 25 مشروع enterprise، من الـ on-premises لحد Kubernetes و Service Mesh و DevSecOps على AWS.',
                        'cta' => 'شوف الـ 25 مشروع',
                        'arch_title' => 'الـ Architecture اللي بتبنيها حتة حتة في الـ 25 مشروع',
                    ],
                ], 'json', 'البرامج الـ 3'],
                ['why_title', '13 سبب يخليك تدرس معانا', 'text', 'عنوان الأسباب'],
                ['why_intro', 'ليه دبلومة الـ DevOps Engineer في Senior Academy بتوصّل طلابنا لأول وظيفة أسرع.', 'textarea', 'وصف الأسباب'],
                ['verify_kicker', 'وكمان', 'text', 'شارة الشهادة'],
                ['verify_title', 'شهادة بـ <bdi dir="ltr">Verification ID</bdi>، أي شركة تقدر تتحقق منها في ثواني', 'html', 'عنوان الشهادة'],
                ['verify_text', 'شهادة معتمدة من Senior Academy، موقعة من م. جمال محمد ومربوطة برقم تحقق فريد. الشركة بتدخل الرقم وتشوف ملف المتدرب كامل، مش ورقة وبس.', 'textarea', 'وصف الشهادة'],
                ['videos_title', 'فيديوهات من Senior', 'text', 'عنوان الفيديوهات'],
                ['videos_text', 'ورش عملية، roadmaps، ومشاريع تخرج.', 'text', 'وصف الفيديوهات'],
                ['gallery_title', 'من قاعات Senior', 'text', 'عنوان الجاليري'],
                ['gallery_text', 'حفلات التخرج، تدريب الشركات، المحاضرات، مشاريع التخرج والمنح.', 'text', 'وصف الجاليري'],
                ['next_title', 'خطوتك الجاية', 'text', 'عنوان خطوتك الجاية'],
            ],

            // choices offered in the instructor and job-seeker forms
            'forms' => [
                ['instructor_topics', ['Linux', 'DevOps', 'CKA', 'AWS', 'Azure', 'GCP', 'Python'], 'json', 'مجالات التدريس'],
                ['instructor_experience', ['2 – 4 سنين', '4 – 7 سنين', 'أكتر من 7'], 'json', 'سنين خبرة المحاضر'],
                ['instructor_teaching', ['أول مرة', 'درّست قبل كده', 'مدرب معتمد'], 'json', 'خبرة التدريس'],
                ['instructor_modes', ['أونلاين', 'حضوري في القاهرة', 'تدريب شركات'], 'json', 'نظام التدريس'],
                ['seeker_skills', ['Linux', 'Docker', 'Kubernetes', 'Terraform', 'Ansible', 'AWS', 'Azure', 'CI/CD', 'Python', 'Monitoring'], 'json', 'المهارات'],
                ['seeker_roles', ['DevOps Engineer', 'Cloud Engineer', 'SRE', 'Platform Engineer', 'DevSecOps Engineer', 'Linux System Admin'], 'json', 'الوظائف المستهدفة'],
                ['seeker_experience', ['حديث تخرج', 'أقل من سنة', '1 – 3 سنين', '3 – 5 سنين', 'أكتر من 5'], 'json', 'سنين الخبرة'],
                ['seeker_cities', ['القاهرة', 'الجيزة', 'الإسكندرية', 'محافظة تانية', 'خارج مصر'], 'json', 'المحافظة'],
                ['seeker_work_modes', ['Remote', 'Hybrid', 'Onsite'], 'json', 'نظام العمل'],
                ['demo_note', 'بياناتك بتوصل لفريق Senior بس ومش بنشاركها مع حد.', 'text', 'ملاحظة تحت فورم المحاضرين والـ CV'],
            ],

            'contact' => [
                ['mobile', $c['mobile'], 'text', 'الموبايل / الحجز'],
                ['mobile_intl', $c['mobile_intl'], 'text', 'الموبايل بالصيغة الدولية'],
                ['office', $c['office'], 'text', 'تليفون المكتب'],
                ['office_intl', $c['office_intl'], 'text', 'المكتب بالصيغة الدولية'],
                ['whatsapp_url', $c['whatsapp_url'], 'url', 'لينك واتساب'],
                ['branch', $c['branch'], 'text', 'اسم الفرع'],
                ['address', $c['address'], 'textarea', 'العنوان'],
                ['address_short', 'عباس العقاد – مدينة نصر - القاهرة', 'text', 'العنوان المختصر (الفوتر)'],
                ['map_url', $c['map_url'], 'url', 'لينك الخريطة'],
                ['website_url', $c['website_url'], 'url', 'الموقع'],
                ['website_label', $c['website_label'], 'text', 'نص لينك الموقع'],
                ['facebook_label', '/seniorsteps.it', 'text', 'نص لينك فيسبوك'],
                ['section_title', 'زورنا أو كلمنا', 'text', 'عنوان قسم التواصل'],
                ['section_text', 'احجز مكانك أو اسأل عن أقرب دفعة: فريق القبول بيرد على واتساب والتليفون.', 'textarea', 'وصف قسم التواصل'],
            ],

            // an empty url hides that icon on the site
            'social' => [
                ['facebook', $c['facebook_url'], 'url', 'Facebook'],
                ['instagram', '', 'url', 'Instagram'],
                ['linkedin', 'https://www.linkedin.com/company/senior-academy', 'url', 'LinkedIn'],
                ['youtube', '', 'url', 'YouTube'],
                ['tiktok', '', 'url', 'TikTok'],
                ['whatsapp', $c['whatsapp_url'], 'url', 'WhatsApp'],
                ['website', $c['website_url'], 'url', 'Website'],
            ],

            // empty = no tracking script on the site
            'seo' => [
                ['ga4_id', '', 'text', 'Google Analytics 4: الـ Measurement ID (G-XXXXXXX)'],
                ['ga4_property_id', '', 'text', 'Google Analytics 4: رقم الـ Property (للإحصائيات في لوحة التحكم)'],
                ['meta_pixel_id', '', 'text', 'Meta Pixel: رقم الـ Pixel (Dataset ID)'],
                ['meta_domain_verification', '', 'text', 'Meta: كود توثيق الدومين (content بتاع facebook-domain-verification)'],
                ['same_as', "https://www.facebook.com/seniorsteps.tech\nhttps://g.page/r/Cdb4hPKXaahIEBM", 'textarea', 'روابط تانية بتاعتنا لجوجل (sameAs): بروفايل Google Business وصفحات زيادة، لينك في كل سطر'],
            ],

            'scholarships' => [
                ['published', '0', 'boolean', 'الصفحة شغالة للزوار (لو مقفولة: الأدمن بس يقدر يفتحها، ومش بتظهر في القائمة ولا في الـ sitemap)'],
                ['open_flutter', '1', 'boolean', 'التقديم مفتوح: Agentic AI Flutter Full Stack Mobile Apps (لو مقفول: المنحة مش بتظهر في الصفحة)'],
                ['open_devops', '1', 'boolean', 'التقديم مفتوح: DevOps (لو مقفول: المنحة مش بتظهر في الصفحة)'],
                ['open_sysadmin', '0', 'boolean', 'التقديم مفتوح: System Administration & Cloud (لو مقفول: المنحة مش بتظهر في الصفحة)'],
                ['notice', '', 'text', 'سطر تنبيه فوق الفورم (مثلًا: التقديم لحد يوم كذا). فاضي = مش بيظهر'],
                ['admin_fee', '300', 'number', 'الرسوم الإدارية بالجنيه (مش بترجع)'],
                ['deposit', '1000', 'number', 'تأمين الجدية بالجنيه (بيرجع في الآخر)'],
                ['whatsapp', '+201038680905', 'text', 'رقم واتساب المنح (غير رقم الأكاديمية)'],
            ],

            'footer' => [
                ['description', 'أكاديمية متخصصة في DevOps و Cloud. بندرّب أفراد وفرق شركات بـ labs حقيقية ومدربين شغالين في المجال.', 'textarea', 'وصف الأكاديمية'],
                ['academy_links', [
                    ['url' => '/about', 'label' => 'من نحن'],
                    ['url' => '/about#trainers', 'label' => 'فريق التدريب'],
                    ['url' => '/#stories', 'label' => 'نجاحات طلابنا'],
                    ['url' => '/testimonials', 'label' => 'آراء طلابنا'],
                    ['url' => '/#gallery', 'label' => 'جاليرى سينيور'],
                    ['url' => '/jobs', 'label' => 'وظائف في المجال'],
                    ['url' => '/blog', 'label' => 'المقالات التقنية'],
                ], 'json', 'عمود الأكاديمية'],
                ['track_links', [
                    ['url' => '/#schedule', 'label' => 'مواعيد الدفعات القادمة', 'icon' => 'calendar'],
                    ['url' => '/courses/devops-diploma', 'label' => 'دبلومة الديف أوبس إنجنير', 'icon' => 'infinity'],
                    ['url' => '/courses/aws-pro', 'label' => 'دبلومة الكلاود', 'icon' => 'cloud'],
                    ['url' => '/courses/devops-workshop', 'label' => 'دبلومة مشاريع الديف أوبس', 'icon' => 'rocket'],
                    ['url' => '/courses/rhcsa', 'label' => 'دبلومة اللينكس', 'icon' => 'terminal'],
                    ['url' => '/courses/openshift', 'label' => 'دبلومة ال أوبن شيفت', 'icon' => 'wheel'],
                    ['url' => '/courses', 'label' => 'كل الدبلومات', 'icon' => 'layers'],
                ], 'json', 'عمود المسارات'],
                ['newsletter_title', 'اشترك في نشرة Senior', 'text', 'عنوان النشرة'],
                ['newsletter_subtitle', 'اختار اللي يهمك ويوصلك على إيميلك', 'text', 'وصف النشرة'],
                ['newsletter_question', 'عايز يوصلك إيه؟', 'text', 'سؤال اختيار المواضيع'],
                ['newsletter_topics', [
                    ['value' => 'news', 'icon' => 'globe', 'label' => 'أخبار تقنية'],
                    ['value' => 'jobs', 'icon' => 'briefcase', 'label' => 'إعلانات وظايف في المجال'],
                    ['value' => 'courses', 'icon' => 'calendar', 'label' => 'جدول الكورسات التدريبية'],
                ], 'json', 'مواضيع النشرة'],
                ['whatsapp_cta', 'احجز واستفسر على واتساب', 'text', 'نص زرار واتساب'],
            ],

            'schedule' => [
                ['updated', $schedule['updated'], 'text', 'آخر تحديث'],
                ['season', $schedule['season'], 'text', 'الموسم'],
                ['running', $schedule['running'], 'json', 'الدفعات الشغالة دلوقتي'],
                ['title', 'مواعيد الدفعات الجاية', 'text', 'عنوان القسم'],
                ['intro', 'جدولنا بيتحدث باستمرار. من 2013 وإحنا شاركنا في نجاح أكتر من 15 ألف متدرب في سوق العمل، والحجز على الدفعة الجاية مفتوح دلوقتي.', 'textarea', 'وصف القسم'],
                ['recorded_discount', '20', 'number', 'خصم الكورسات المسجلة (%)'],
                ['returning_discount', '20', 'number', 'خصم طلاب Senior السابقين (%)'],
                ['recorded_title', 'الكورسات المسجلة', 'text', 'عنوان المسجل'],
                ['recorded_text', 'نفس كورساتنا بخصم 20% عن سعر اللايف: تسجيلات المحاضرات واللابات كاملة، تتفرج عليها في أي وقت. مناسبة لو المواعيد مش ظابطة معاك أو مستعجل وعايز تخلص أسرع.', 'textarea', 'وصف المسجل'],
                ['cta_title', 'مش لاقي الميعاد المناسب؟', 'text', 'عنوان CTA'],
                ['cta_text', 'سجل بياناتك ونكلمك أول ما دفعة جديدة تنزل.', 'text', 'نص CTA'],
            ],

            'about' => [
                ['kicker', 'من نحن', 'text', 'العنوان الصغير'],
                ['story_eyebrow', 'الحكاية', 'text', 'عنوان الحكاية الصغير'],
                ['story_title', 'من قاعة في مدينة نصر… لمتدربين في 24 دولة.', 'text', 'عنوان الحكاية'],
                ['story_punch', 'بقينا بنعلّم <em>seniors</em>.', 'html', 'جملة ختام المرحلة الأخيرة'],
                ['story_close', '13 سنة… ولسه بنعمل نفس الحاجة اللي بدأنا بيها: <em>senior بيمسك إيد اللي جاي وراه.</em>', 'html', 'ختام الحكاية'],
                ['stats_title', 'إحصائيات بنعتز بها', 'text', 'عنوان الأرقام'],
                ['returning_title', 'بييجوا… وبيرجعوا تاني', 'text', 'عنوان المتدربين الراجعين'],
                ['popular_paths_title', 'أشهر الطرق اللي مشيوها معانا', 'text', 'عنوان أشهر الطرق'],
                ['popular_paths', ['DevOps → DevOps Workshop', 'Linux → DevOps', 'DevOps → OpenShift', 'DevOps → Cloud', 'Frontend → PHP', 'Oracle → Java'], 'json', 'أشهر الطرق'],
                ['chart_title', 'من طلبة… لمحترفين', 'text', 'عنوان الجراف'],
                ['chart_subtitle', 'نسبة المتدربين اللي كانوا شغالين فعلًا وقت ما سجّلوا معانا', 'text', 'وصف الجراف'],
                ['universities_title', 'طلابنا جايين من', 'text', 'عنوان الجامعات'],
                ['universities', ['HTI', 'جامعة الزقازيق', 'أكاديمية الشروق', 'عين شمس', 'الأزهر', 'حلوان', 'قناة السويس', 'المنصورة', 'المنوفية', 'القاهرة', 'أسيوط', 'طنطا', 'ITI'], 'json', 'الجامعات'],
                ['universities_more', 'و+25 غيرهم', 'text', 'باقي الجامعات'],
                ['countries_title', 'ومن برا مصر', 'text', 'عنوان الدول'],
                ['countries', ['السعودية', 'الإمارات', 'الكويت', 'ألمانيا', 'كندا وأمريكا', 'ليبيا', 'السودان', 'عُمان', 'المغرب', 'قطر', 'الأردن', 'تونس', 'فلسطين', 'فرنسا'], 'json', 'الدول'],
                ['countries_more', 'و+10 دول تانية', 'text', 'باقي الدول'],
                ['vision', 'إن كل مهندس عربي يلاقي senior يمسك إيده في الخطوة الجاية من مشواره.', 'textarea', 'رؤيتنا'],
                ['mission', 'تدريب عملي على إيد مهندسين شغالين فعلًا في السوق، بنفس الأدوات والمشاكل اللي هتقابلها في شغلك، من أول خطوة لحد أعلى الشهادات.', 'textarea', 'رسالتنا'],
                ['lead_eyebrow', 'خبير تطوير قسم الـ DevOps والـ Cloud', 'text', 'عنوان م. جمال (فوق اسمه)'],
                ['trainers_eyebrow', 'المدربين', 'text', 'عنوان المدربين الصغير'],
                ['trainers_title', 'بيدرّبوا اللي بيعملوه كل يوم في شغلهم', 'text', 'عنوان المدربين'],
                ['past_trainers_title', 'إيدين علّمت في سينيور على مر السنين', 'text', 'عنوان المدربين السابقين'],
                ['partners_eyebrow', 'عملاؤنا وشركاؤنا', 'text', 'عنوان الشركاء الصغير'],
                ['partners_title', 'ناس وثقوا فينا', 'text', 'عنوان الشركاء'],
                ['alumni_eyebrow', 'من القاعة للشركات', 'text', 'عنوان الخريجين الصغير'],
                ['alumni_title', 'خريجينا بيشتغلوا في', 'text', 'عنوان الخريجين'],
                ['alumni_text', $proof['replace']['alumni_text'][1], 'textarea', 'وصف الخريجين'],
                ['alumni_companies', $proof['replace']['alumni_companies'][1], 'json', 'شركات الخريجين (اللي عندنا إثبات إن خريج اشتغل فيها)'],
                ['gallery_eyebrow', 'من جوه القاعة', 'text', 'عنوان الجاليري الصغير'],
                ['gallery_title', '13 سنة من المحاضرات والمعامل', 'text', 'عنوان الجاليري'],
                ['closing_title', 'الخطوة الجاية بتاعتك؟', 'text', 'عنوان الختام'],
            ],

            'testimonials' => [
                ['tag_labels', $labels['tags'], 'json', 'تصنيفات الفيدباك'],
                ['type_labels', $labels['types'], 'json', 'أنواع الفيدباك'],
                ['cta_title', 'عايز تبقى القصة الجاية؟', 'text', 'عنوان CTA'],
                ['cta_text', 'كلمنا على واتساب ونساعدك تختار المسار المناسب لخبرتك.', 'text', 'نص CTA'],
            ],
        ];

        // "من نحن" content with proof (honor roll, feedback, polls, certificates), numbered after the about rows.
        foreach ($proof['settings'] as $row) {
            $settings['about'][] = $row;
        }

        foreach ($settings as $group => $rows) {
            foreach ($rows as $i => [$key, $value, $type, $label]) {
                Setting::updateOrCreate(
                    ['group' => $group, 'key' => $key],
                    [
                        'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $value,
                        'type' => $type,
                        'label' => $label,
                        'sort_order' => $i + 1,
                    ],
                );
            }
        }
    }
}
